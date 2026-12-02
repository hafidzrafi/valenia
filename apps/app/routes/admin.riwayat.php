<?php

declare(strict_types=1);

/**
 * /admin/riwayat: every visit from every date, searchable and paged.
 *
 * The detail is an overlay driven by the ?detail= parameter: the modal markup is
 * rendered on the server, so a visit can be linked to directly and the overlay
 * needs no client-side state.
 */
return [
    '_middleware' => ['role:admin,perawat'],

    'GET' => static function (Request $request): string {
        $search = (string) (request_input('q') ?? '');
        $serviceId = (string) (request_input('poli') ?? '');
        $status = (string) (request_input('status') ?? '');
        $page = (int) (request_input('halaman') ?? '1');
        $detailId = (string) (request_input('detail') ?? '');

        return view('admin.riwayat', [
            'title' => 'Riwayat Kunjungan',
            'history' => visit_history_page($search, $serviceId, $status, $page),
            'detail' => '' === $detailId ? null : visit_history_detail($detailId),
            'search' => $search,
            'serviceId' => $serviceId,
            'status' => $status,
            'services' => list_services_with_counts(),
            'role' => (string) $request->attribute('role'),
            'flash' => take_staff_flash(),
        ]);
    },
];
