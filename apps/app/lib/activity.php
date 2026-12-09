<?php

declare(strict_types=1);

/**
 * Account activity feed (VALENIA-72).
 *
 * Combines authentication events and the append-only data audit trail into a
 * single, paginated list for /admin/profil and /admin/profil/aktivitas. Labels
 * are mapped in PHP so the database stores no display text.
 */

/**
 * @return array{rows: list<array<string, string>>, total: int, page: int, pages: int, perPage: int}
 */
function user_activity_page(string $userId, string $username, int $page = 1, int $perPage = 8): array
{
    $perPage = max(1, min($perPage, 50));
    $total = user_activity_total($userId, $username);
    $pages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $pages));
    $offset = ($page - 1) * $perPage;

    $stmt = db()->prepare(
        "WITH events AS (
            SELECT 'auth' AS source,
                   ae.id::text AS ref,
                   ae.event AS event,
                   ae.user_agent,
                   NULL::text AS table_name,
                   NULL::text AS action,
                   NULL::jsonb AS old_data,
                   NULL::jsonb AS new_data,
                   ae.created_at
            FROM auth_events ae
            WHERE ae.user_id = :uid_auth
               OR (ae.user_id IS NULL AND ae.username = :username)
            UNION ALL
            SELECT 'audit',
                   a.id::text,
                   NULL,
                   NULL,
                   a.table_name,
                   a.action,
                   a.old_data,
                   a.new_data,
                   a.created_at
            FROM audit_logs a
            WHERE a.actor_id = :uid_audit
        )
        SELECT *
        FROM events
        ORDER BY created_at DESC, ref DESC
        LIMIT :take OFFSET :skip"
    );
    $stmt->bindValue('uid_auth', $userId);
    $stmt->bindValue('username', $username);
    $stmt->bindValue('uid_audit', $userId);
    $stmt->bindValue('take', $perPage, PDO::PARAM_INT);
    $stmt->bindValue('skip', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $rows = [];

    foreach ($stmt->fetchAll() as $row) {
        $rows[] = activity_row($row);
    }

    return [
        'rows' => $rows,
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'perPage' => $perPage,
    ];
}

/**
 * @return list<array<string, string>>
 */
function user_recent_activity(string $userId, string $username, int $limit = 5): array
{
    $result = user_activity_page($userId, $username, 1, max(1, min($limit, 50)));

    return $result['rows'];
}

function user_activity_total(string $userId, string $username): int
{
    $stmt = db()->prepare(
        'SELECT
            (SELECT count(*) FROM auth_events
             WHERE user_id = :uid_auth
                OR (user_id IS NULL AND username = :username))
          + (SELECT count(*) FROM audit_logs WHERE actor_id = :uid_audit) AS total'
    );
    $stmt->execute([
        'uid_auth' => $userId,
        'username' => $username,
        'uid_audit' => $userId,
    ]);

    return (int) $stmt->fetchColumn();
}

/**
 * Turn one union row into the shape the activity component expects.
 *
 * @param array<string, mixed> $row
 *
 * @return array{ikon: string, judul: string, detail: string, waktu: string, label: string}
 */
function activity_row(array $row): array
{
    $time = activity_time($row['created_at'] ?? null);
    [$title, $detail, $icon] = 'audit' === ($row['source'] ?? '')
        ? activity_audit_label($row)
        : activity_auth_label($row);

    return [
        'ikon' => $icon,
        'judul' => $title,
        'detail' => $detail,
        'waktu' => $time['waktu'],
        'label' => $time['label'],
    ];
}

/**
 * @param array<string, mixed> $row
 *
 * @return array{0: string, 1: string, 2: string}
 */
function activity_auth_label(array $row): array
{
    $device = activity_device_label(
        is_string($row['user_agent'] ?? null) ? $row['user_agent'] : null
    );

    return match ((string) ($row['event'] ?? '')) {
        'login_success' => ['Login ke sistem', 'Akses dari perangkat '.$device, 'ph-sign-in'],
        'login_failure' => ['Login gagal', 'Percobaan login dari perangkat '.$device, 'ph-warning-circle'],
        'locked' => ['Akun dikunci', 'Terlalu banyak percobaan login', 'ph-lock-key'],
        'logout' => ['Logout dari sistem', 'Sesi berakhir dari perangkat '.$device, 'ph-sign-out'],
        'password_change' => ['Mengganti password', 'Password akun berhasil diperbarui', 'ph-lock-key'],
        'password_reset' => ['Password direset', 'Password sementara dibuat oleh admin', 'ph-key'],
        default => ['Aktivitas autentikasi', 'Peristiwa autentikasi tercatat', 'ph-shield-check'],
    };
}

/**
 * @param array<string, mixed> $row
 *
 * @return array{0: string, 1: string, 2: string}
 */
function activity_audit_label(array $row): array
{
    $table = (string) ($row['table_name'] ?? '');
    $action = (string) ($row['action'] ?? '');
    $old = activity_json($row['old_data'] ?? null);
    $new = activity_json($row['new_data'] ?? null);

    if ('visits' === $table) {
        return match ($action) {
            'INSERT' => ['Menambahkan antrian pasien baru', 'Kunjungan pasien dicatat', 'ph-user-plus'],
            'DELETE' => ['Menghapus kunjungan', 'Data kunjungan dihapus', 'ph-trash'],
            default => [
                'Memperbarui kunjungan',
                'Status: '.activity_status((string) ($old['status'] ?? '')).' → '.activity_status((string) ($new['status'] ?? '')),
                'ph-pencil-simple',
            ],
        };
    }

    if ('examinations' === $table) {
        return 'INSERT' === $action
            ? ['Menyimpan hasil pemeriksaan', 'Diagnosis dan tindakan dicatat', 'ph-clipboard-text']
            : ['Memperbarui hasil pemeriksaan', 'Diagnosis atau tindakan diperbarui', 'ph-clipboard-text'];
    }

    if ('doctor_attendance' === $table) {
        return match ($action) {
            'DELETE' => ['Menghapus kehadiran tenaga medis', 'Catatan kehadiran dihapus', 'ph-user-minus'],
            default => ['Memperbarui kehadiran tenaga medis', 'Status kehadiran dokter dicatat', 'ph-user-check'],
        };
    }

    return [
        'Memperbarui data sistem',
        '' !== $table ? 'Tabel '.$table.' diperbarui' : 'Data sistem diperbarui',
        'ph-database',
    ];
}

function activity_status(string $status): string
{
    return match ($status) {
        'menunggu' => 'Menunggu',
        'dilayani' => 'Dilayani',
        'selesai' => 'Selesai',
        'batal' => 'Dibatalkan',
        'expired' => 'Kedaluwarsa',
        default => '' !== $status ? ucfirst($status) : '-',
    };
}

/**
 * PDO returns jsonb as a string; decode it defensively.
 *
 * @return array<string, mixed>
 */
function activity_json(mixed $value): array
{
    if (is_array($value)) {
        return $value;
    }

    if (!is_string($value) || '' === $value) {
        return [];
    }

    $decoded = json_decode($value, true);

    return is_array($decoded) ? $decoded : [];
}

/**
 * @return array{label: string, waktu: string}
 */
function activity_time(mixed $value): array
{
    $zone = new DateTimeZone('Asia/Jakarta');

    try {
        $time = new DateTimeImmutable((string) $value);
        $time = $time->setTimezone($zone);
    } catch (Throwable) {
        return ['label' => '-', 'waktu' => '-'];
    }

    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $monthsShort = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    $day = $time->format('Y-m-d');
    $today = (new DateTimeImmutable('today', $zone))->format('Y-m-d');
    $yesterday = (new DateTimeImmutable('yesterday', $zone))->format('Y-m-d');
    $month = (int) $time->format('n');

    if ($day === $today) {
        return ['label' => 'Hari ini', 'waktu' => 'Hari ini, '.$time->format('H:i')];
    }

    if ($day === $yesterday) {
        return ['label' => 'Kemarin', 'waktu' => 'Kemarin, '.$time->format('H:i')];
    }

    return [
        'label' => $time->format('j').' '.$months[$month].' '.$time->format('Y'),
        'waktu' => $time->format('j').' '.$monthsShort[$month].', '.$time->format('H:i'),
    ];
}

function activity_device_label(?string $userAgent): string
{
    $ua = (string) $userAgent;

    if ('' === $ua) {
        return '-';
    }

    $browser = match (true) {
        str_contains($ua, 'Edg/') => 'Edge',
        str_contains($ua, 'OPR/') => 'Opera',
        str_contains($ua, 'Firefox/') => 'Firefox',
        str_contains($ua, 'Chrome/') => 'Chrome',
        str_contains($ua, 'Safari/') => 'Safari',
        default => 'Browser lain',
    };

    $system = match (true) {
        str_contains($ua, 'Android') => 'Android',
        str_contains($ua, 'iPhone'), str_contains($ua, 'iPad') => 'iOS',
        str_contains($ua, 'Windows') => 'Windows',
        str_contains($ua, 'Mac OS X'), str_contains($ua, 'Macintosh') => 'macOS',
        str_contains($ua, 'Linux') => 'Linux',
        default => 'OS lain',
    };

    return $browser.', '.$system;
}
