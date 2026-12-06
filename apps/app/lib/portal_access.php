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
    $identityMax = (int) ($config['portal_rate_limit_attempts'] ?? 5);
    $ipMax = (int) ($config['portal_rate_limit_ip_attempts'] ?? 20);
    $window = (int) ($config['portal_rate_limit_window_seconds'] ?? 900);

    if ($window <= 0 || ($identityMax <= 0 && $ipMax <= 0)) {
        return false;
    }

    $since = (new DateTimeImmutable('-'.$window.' seconds'))->format('Y-m-d H:i:sP');
    $identityNumber = trim($identityNumber);
    $ip = isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR'])
        ? $_SERVER['REMOTE_ADDR']
        : '';

    $stmt = db()->prepare(
        "SELECT
            (SELECT count(*) FROM portal_access_events
             WHERE event = 'unlock_failure'
               AND identity_number = :identity
               AND created_at >= :since_identity) AS identity_failures,
            (SELECT count(*) FROM portal_access_events
             WHERE event = 'unlock_failure'
               AND ip_address = :ip
               AND created_at >= :since_ip) AS ip_failures"
    );
    $stmt->execute([
        'identity' => '' !== $identityNumber ? $identityNumber : null,
        'since_identity' => $since,
        'ip' => '' !== $ip ? $ip : null,
        'since_ip' => $since,
    ]);
    $counts = $stmt->fetch();
    $counts = is_array($counts) ? $counts : ['identity_failures' => 0, 'ip_failures' => 0];

    $identityBlocked = $identityMax > 0
        && '' !== $identityNumber
        && (int) $counts['identity_failures'] >= $identityMax;
    $ipBlocked = $ipMax > 0
        && '' !== $ip
        && (int) $counts['ip_failures'] >= $ipMax;

    return $identityBlocked || $ipBlocked;
}

/** Serialise attempts for one identity (or IP) inside the current transaction. */
function portal_lock_unlock_attempt(string $identityNumber): void
{
    $identityNumber = trim($identityNumber);
    $key = '' !== $identityNumber
        ? 'identity:'.$identityNumber
        : 'ip:'.(isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown');

    db()->prepare('SELECT pg_advisory_xact_lock(hashtext(:key))')
        ->execute(['key' => 'portal:'.$key])
    ;
}

function portal_unlock_retry_minutes(int $windowSeconds): int
{
    return max(1, (int) ceil($windowSeconds / 60));
}
