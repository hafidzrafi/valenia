<?php

declare(strict_types=1);

return [
    'POST' => static function (Request $request): Response {
        $patient = portal_patient();

        if (is_array($patient)) {
            portal_access_log(
                'lock',
                (string) ($patient['identity_number'] ?? ''),
                (string) $patient['id'],
            );
        }

        lock_portal();

        return redirect('/form-riwayat');
    },
];
