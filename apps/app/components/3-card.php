<?php

$services = [];
$attendance = $attendance ?? [];

foreach ($attendance as $medis) {
    $serviceName = (string) $medis['service_name'];
    $present = (bool) $medis['is_present'];
    $start = null !== ($medis['start_time'] ?? null) ? substr((string) $medis['start_time'], 0, 5) : '';
    $end = null !== ($medis['end_time'] ?? null) ? substr((string) $medis['end_time'], 0, 5) : '';
    $hours = ('' !== $start && '' !== $end) ? $start . ' - ' . $end : '-';

    // create the group the first time for each service
    if (!isset($services[$serviceName])) {
        $services[$serviceName] = [
            'service_name' => $serviceName,
            'is_available' => false,
            'hours' => $hours,
        ];
    }

    if ($present) {
        $services[$serviceName]['is_available'] = true;
        $services[$serviceName]['hours'] = $hours;
    }
}
?>




<div class="flex justify-center items-center py-8 relative z-10">
    <div class="flex flex-wrap justify-center gap-8">

        <?php foreach ($services as $service) { ?>
            <?php
            $serviceName = $service['service_name'];
            $isavailable = $service['is_available'];
            $jam = $service['hours'];
            $status = 'closed';
            $labelfortag = 'Tutup';
            $isDisabled = 'true';

            if ($isavailable && '-' !== $jam) {
                $status = 'positive';
                $labelfortag = 'Buka';
                $isDisabled = 'false';
            }

            $serviceimg = [
                'Poli Umum' => '/images/poliumum.webp',
                'Poli Gigi' => '/images/poligigi.webp',
                'Konseling/Psikologi' => '/images/konseling.webp',
            ];
            $imageform = $serviceimg[$serviceName];

            $formvalue = [
                'Poli Umum' => 'POLI UMUM',
                'Poli Gigi' => 'POLI GIGI',
                'Konseling/Psikologi' => 'KONSELING',
            ];
            $valueform = $formvalue[$serviceName] ?? '';

            $formname = [
                'Poli Umum' => 'Poli Umum',
                'Poli Gigi' => 'Poli Gigi',
                'Konseling/Psikologi' => 'Konseling',
            ];
            $nameform = $formname[$serviceName] ?? $serviceName;
            ?>

            <form action="/form" method="post">
                <input type="hidden" name="heroform" value="<?php echo $valueform; ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full text-left disabled:pointer-events-none disabled:opacity-85 disabled:grayscale-25"
                    x-data="{isDisabled: <?= $isDisabled ?>}"
                    :disabled="isDisabled">
                    <div class="flex flex-col w-80 h-110 bg-cover bg-center p-4 transition-all transform hover:scale-110  hover:outline-4 
                    hover:outline-teal-500 hover:shadow-2xl hover:shadow-teal-700/75 shadow-md shadow-gray-500 active:scale-100
                    "
                        style="background-image: linear-gradient(180deg, rgba(102,102,102,0) 50.48%, rgba(0,0,0,0.7) 78.85%), url('<?php echo $imageform; ?>');">
                      
                        <div class="mt-auto">
                            <h3 class="text-4xl font-bold m-2 text-white"><?php echo $nameform; ?></h3>
                            <div class="scale-80 left-0 -translate-x-4">
                                <?php
                                $status_tag = $status;
                                $label_tag = $labelfortag;

                                include __DIR__ . '/../components/tag.php';
                                ?>
                            </div>
                        </div>
                    </div>
                </button>
            </form>
        <?php } ?>
    </div>
</div>