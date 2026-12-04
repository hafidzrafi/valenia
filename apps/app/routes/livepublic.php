<?php

declare(strict_types=1);

return [
    'GET' => static function (Request $request): string {
        $visits = staff_today_visits();


        return view('livepublic', [
            'title' => 'LIVE VALENIA',
            'boards' => queue_boards(),
            'attendance' => staff_attendance_today(),
            'visits' => $visits,
        ]);
    },
];
