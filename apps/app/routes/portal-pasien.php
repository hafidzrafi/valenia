<?php

declare(strict_types=1);

return [
    'GET' => static function (Request $request): Response|string {
        $patient = portal_patient();

        if (!is_array($patient)) {
            return redirect('/form-riwayat');
        }

        $page = max(1, (int) (request_input('page', '1') ?? '1'));
        $visit = request_input('visit');
        $data = portal_data((string) $patient['id'], $visit, $page);
        portal_access_log(
            'open',
            (string) ($patient['identity_number'] ?? ''),
            (string) $patient['id'],
            is_string($visit) ? $visit : null,
        );
        $flash = $_SESSION['portal_flash'] ?? null;
        unset($_SESSION['portal_flash']);

        $pagination = $data['pagination'];

        if ($page > $pagination['pages']) {
            $query = ['page' => (string) $pagination['pages']];

            if (is_string($visit) && '' !== $visit) {
                $query['visit'] = $visit;
            }

            return redirect('/portal-pasien?'.http_build_query($query));
        }

        return view('portal-pasien', [
            'title' => 'Portal Pasien',
            'patient' => $patient,
            'active' => $data['active'],
            'selected' => $data['selected'],
            'history' => $data['history'],
            'pagination' => $pagination,
            'selectedVisitId' => is_string($visit) ? $visit : null,
            'boards' => queue_boards(),
            'attendance' => staff_attendance_today(),
            'flash' => is_string($flash) ? $flash : null,
        ]);
    },

    'POST' => static function (Request $request): Response {
        $identity = trim((string) request_input('nim_nip', ''));
        $birthDate = (string) request_input('tanggal_lahir', '');
        $pdo = db();

        try {
            // Serialise attempts per identity/IP so two concurrent requests
            // cannot both pass when only one attempt slot remains.
            $pdo->beginTransaction();
            portal_lock_unlock_attempt($identity);

            if (portal_unlock_blocked($identity)) {
                portal_access_log('unlock_throttled', $identity);
                $pdo->commit();
                $window = (int) (registration_config()['portal_rate_limit_window_seconds'] ?? 900);

                $_SESSION['portal_old'] = ['nim_nip' => $identity, 'tanggal_lahir' => $birthDate];
                $_SESSION['portal_error'] = 'Terlalu banyak percobaan. Coba lagi dalam '
                    .portal_unlock_retry_minutes($window).' menit.';

                return redirect('/form-riwayat');
            }

            $patient = find_patient_for_portal($identity, $birthDate);

            if (!is_array($patient)) {
                portal_access_log('unlock_failure', $identity);
                $pdo->commit();
                $_SESSION['portal_old'] = ['nim_nip' => $identity, 'tanggal_lahir' => $birthDate];
                $_SESSION['portal_error'] = 'Data pasien tidak ditemukan atau tidak cocok.';

                return redirect('/form-riwayat');
            }

            portal_access_log('unlock_success', $identity, (string) $patient['id']);
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            app_log('error', 'Unlock portal gagal: '.$exception->getMessage());
            $_SESSION['portal_error'] = 'Terjadi kesalahan. Coba lagi.';

            return redirect('/form-riwayat');
        }

        unset($_SESSION['portal_old'], $_SESSION['portal_error']);
        unlock_portal((string) $patient['id']);

        return redirect('/portal-pasien');
    },
];
