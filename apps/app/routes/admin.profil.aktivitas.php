<?php

declare(strict_types=1);

/**
 * /admin/profil/aktivitas: riwayat aktivitas akun yang sedang login (VALENIA-44/72).
 *
 * Sumber data: auth_events (login/logout/password) dan audit_logs (perubahan
 * data medis). Halaman dipotong di query dengan LIMIT/OFFSET.
 */
return [
    '_middleware' => ['role:admin'],

    'GET' => static function (Request $request): string {
        $page = max(1, (int) (request_input('page') ?? 1));
        $result = user_activity_page(
            (string) $request->attribute('user_id'),
            (string) $request->attribute('user'),
            $page,
            8,
        );

        $perGrup = [];

        foreach ($result['rows'] as $row) {
            $perGrup[$row['label']][] = $row;
        }

        $kelompok = [];

        foreach ($perGrup as $label => $rows) {
            $kelompok[] = ['label' => (string) $label, 'baris' => $rows];
        }

        return view('admin.profil.aktivitas', [
            'title' => 'Riwayat Aktivitas',
            'role' => (string) $request->attribute('role'),
            'token' => csrf_token(),
            'kelompok' => $kelompok,
            'halaman' => $result['page'],
            'jumlahHalaman' => $result['pages'],
            'total' => $result['total'],
            'perHalaman' => $result['perPage'],
        ]);
    },
];
