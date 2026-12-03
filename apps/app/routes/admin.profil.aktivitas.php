<?php

declare(strict_types=1);

/**
 * /admin/profil/aktivitas: riwayat aktivitas akun yang sedang login (VALENIA-44).
 *
 * Data masih contoh (40 baris). Halaman dipotong per 8 aktivitas lewat ?page=N.
 * TODO(backend): ganti $semua dengan riwayat asli (auth_events dan audit_logs),
 * dan pindahkan pemotongan halaman ke query (LIMIT/OFFSET).
 */
return [
    '_middleware' => ['role:admin'],

    'GET' => static function (Request $request): string {
        $a = static fn (string $grup, string $ikon, string $judul, string $detail, string $waktu): array => [
            'grup' => $grup, 'ikon' => $ikon, 'judul' => $judul, 'detail' => $detail, 'waktu' => $waktu,
        ];

        $semua = [
            $a('Hari ini', 'ph-sign-in', 'Login ke sistem', 'Akses dari perangkat Chrome, Windows', 'Hari ini, 08:15'),
            $a('Hari ini', 'ph-user-plus', 'Menambahkan antrian pasien baru', 'Antrian Poli Umum, nomor A-012', 'Hari ini, 08:32'),
            $a('Kemarin', 'ph-calendar-dots', 'Mengubah jadwal tenaga medis', 'Jadwal praktik Poli Umum', 'Kemarin, 15:40'),
            $a('Kemarin', 'ph-database', 'Memperbarui data master', 'Data dokter', 'Kemarin, 10:05'),
            $a('14 November 2026', 'ph-chart-bar', 'Mengunduh rekap bulanan', 'Rekap bulan Oktober', '14 Nov, 09:20'),
            $a('14 November 2026', 'ph-lock-key', 'Mengganti password', 'Password akun berhasil diperbarui', '14 Nov, 08:02'),
            $a('14 November 2026', 'ph-sign-out', 'Logout dari sistem', 'Sesi berakhir dari perangkat Chrome, Windows', '14 Nov, 07:40'),
            $a('13 November 2026', 'ph-sign-in', 'Login ke sistem', 'Akses dari perangkat Chrome, Windows', '13 Nov, 08:10'),
            $a('13 November 2026', 'ph-user-plus', 'Menambahkan antrian pasien baru', 'Antrian Poli Gigi, nomor B-004', '13 Nov, 09:05'),
            $a('13 November 2026', 'ph-sign-out', 'Logout dari sistem', 'Sesi berakhir dari perangkat Chrome, Windows', '13 Nov, 16:45'),
            $a('12 November 2026', 'ph-sign-in', 'Login ke sistem', 'Akses dari perangkat Chrome, Windows', '12 Nov, 08:00'),
            $a('12 November 2026', 'ph-calendar-dots', 'Mengubah jadwal tenaga medis', 'Jadwal praktik Poli Gigi', '12 Nov, 10:30'),
            $a('12 November 2026', 'ph-database', 'Memperbarui data master', 'Data poli', '12 Nov, 11:15'),
            $a('12 November 2026', 'ph-sign-out', 'Logout dari sistem', 'Sesi berakhir dari perangkat Chrome, Windows', '12 Nov, 16:20'),
            $a('11 November 2026', 'ph-sign-in', 'Login ke sistem', 'Akses dari perangkat Chrome, Windows', '11 Nov, 08:05'),
            $a('11 November 2026', 'ph-user-plus', 'Menambahkan antrian pasien baru', 'Antrian Konseling, nomor C-002', '11 Nov, 09:40'),
            $a('11 November 2026', 'ph-chart-bar', 'Mengunduh rekap bulanan', 'Rekap bulan September', '11 Nov, 13:25'),
            $a('11 November 2026', 'ph-sign-out', 'Logout dari sistem', 'Sesi berakhir dari perangkat Chrome, Windows', '11 Nov, 16:00'),
        ];

        // Data contoh tambahan (22 baris) supaya total 40 baris = 5 halaman.
        // TODO(backend): hapus bersama $semua saat riwayat asli tersambung.
        $tambahan = [
            ['ph-sign-in', 'Login ke sistem', 'Akses dari perangkat Chrome, Windows'],
            ['ph-calendar-dots', 'Mengubah jadwal tenaga medis', 'Jadwal praktik Poli Umum'],
            ['ph-sign-out', 'Logout dari sistem', 'Sesi berakhir dari perangkat Chrome, Windows'],
        ];

        for ($i = 0; $i < 22; ++$i) {
            [$ikon, $judul, $detail] = $tambahan[$i % 3];
            $tanggal = $i < 11 ? '10' : '9';
            $semua[] = $a(
                $tanggal.' November 2026',
                $ikon,
                $judul,
                $detail,
                $tanggal.' Nov, '.sprintf('%02d', 17 - ($i % 11)).':00',
            );
        }

        $perHalaman = 8;
        $total = count($semua);
        $jumlahHalaman = max(1, (int) ceil($total / $perHalaman));
        $halaman = max(1, min((int) (request_input('page') ?? 1), $jumlahHalaman));

        $perGrup = [];

        foreach (array_slice($semua, ($halaman - 1) * $perHalaman, $perHalaman) as $baris) {
            $perGrup[$baris['grup']][] = $baris;
        }

        $kelompok = [];

        foreach ($perGrup as $label => $isi) {
            $kelompok[] = ['label' => (string) $label, 'baris' => $isi];
        }

        return view('admin.profil.aktivitas', [
            'title' => 'Riwayat Aktivitas',
            'role' => (string) $request->attribute('role'),
            'token' => csrf_token(),
            'kelompok' => $kelompok,
            'halaman' => $halaman,
            'jumlahHalaman' => $jumlahHalaman,
            'total' => $total,
            'perHalaman' => $perHalaman,
        ]);
    },
];
