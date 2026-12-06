<?php

declare(strict_types=1);

/**
 * Portal access trail and unlock throttle (FR-HIS-04 / VALENIA-72).
 *
 * Every unlock attempt is recorded; repeated failures for the same identity (or
 * IP when the identity is empty) block further attempts for a configurable
 * window. Writes are best-effort and never block the patient flow.
 */
function portal_access_log(
    string $event,
    ?string $identityNumber = null,
    ?string $patientId = null,
    ?string $visitId = null,
): void {
    try {
        $stmt = db()->prepare(
            'INSERT INTO portal_access_events
                (event, identity_number, patient_id, visit_id, ip_address, user_agent)
             VALUES
                (:event, :identity, :patient, :visit, :ip, :agent)'
        );
        $stmt->bindValue('event', $event);
        $stmt->bindValue(
            'identity',
            is_string($identityNumber) && '' !== trim($identityNumber) ? trim($identityNumber) : null,
            null === $identityNumber || '' === trim($identityNumber) ? PDO::PARAM_NULL : PDO::PARAM_STR
        );
        $stmt->bindValue('patient', $patientId, null === $patientId ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue('visit', $visitId, null === $visitId ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(
            'ip',
            isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : null,
            isset($_SERVER['REMOTE_ADDR']) ? PDO::PARAM_STR : PDO::PARAM_NULL
        );
        $stmt->bindValue(
            'agent',
            isset($_SERVER['HTTP_USER_AGENT']) && is_string($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : null,
            isset($_SERVER['HTTP_USER_AGENT']) ? PDO::PARAM_STR : PDO::PARAM_NULL
        );
        $stmt->execute();
    } catch (Throwable $exception) {
        app_log('error', 'Gagal menulis portal_access_events: '.$exception->getMessage());
    }
}

function portal_unlock_blocked(string $identityNumber): bool
{
    $config = registration_config();
    $max = (int) ($config['portal_rate_limit_attempts'] ?? 5);
    $window = (int) ($config['portal_rate_limit_window_seconds'] ?? 900);

    if ($max <= 0 || $window <= 0) {
        return false;
    }

    $since = (new DateTimeImmutable('-'.$window.' seconds'))->format('Y-m-d H:i:sP');
    $identityNumber = trim($identityNumber);

    if ('' !== $identityNumber) {
        $stmt = db()->prepare(
            "SELECT count(*)
             FROM portal_access_events
             WHERE event IN ('unlock_failure', 'unlock_throttled')
               AND identity_number = :identity
               AND created_at >= :since"
        );
        $stmt->execute(['identity' => $identityNumber, 'since' => $since]);

        return (int) $stmt->fetchColumn() >= $max;
    }

    $ip = isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR'])
        ? $_SERVER['REMOTE_ADDR']
        : '';

    if ('' === $ip) {
        return false;
    }

    $stmt = db()->prepare(
        "SELECT count(*)
         FROM portal_access_events
         WHERE event IN ('unlock_failure', 'unlock_throttled')
           AND identity_number IS NULL
           AND ip_address = :ip
           AND created_at >= :since"
    );
    $stmt->execute(['ip' => $ip, 'since' => $since]);

    return (int) $stmt->fetchColumn() >= $max;
}

function portal_unlock_retry_minutes(int $windowSeconds): int
{
    return max(1, (int) ceil($windowSeconds / 60));
}
