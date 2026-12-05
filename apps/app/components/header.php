<?php

$services = [];
$attendance = $attendance ?? [];

foreach ($attendance as $medis) {
    $serviceName = (string) $medis['service_name'];
    $present = (bool) $medis['is_present'];
    $start = null !== ($medis['start_time'] ?? null) ? substr((string) $medis['start_time'], 0, 5) : '';
    $end = null !== ($medis['end_time'] ?? null) ? substr((string) $medis['end_time'], 0, 5) : '';
    $hours = ('' !== $start && '' !== $end) ? $start.' - '.$end : '-';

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

<div class="fixed inset-x-0 mx-auto w-fit max-w-full z-50 max-lg:bottom-0 max-lg:mb-12 mt-6 h-20 px-8 bg-gradient-to-br from-white/90 to-white/60 rounded-full shadow-md shadow-gray-500 backdrop-blur-xl flex justify-between items-center">
    <div class="flex items-center gap-3">

        <a href="/" class="flex flex-row gap-2">
            <div class="size-16 relative">
                <img src="/images/valenia-logo.svg" alt="Logo Perusahaan" class=" object-contain" />
            </div>
            <span class="max-md:hidden text-teal-500 text-2xl font-light font-stretch:expanded font-display tracking-wider translate-y-4">
                VALENIA
            </span>
        </a>
    </div>
    <div class="flex items-center gap-12 max-lg:gap-4">
        <nav class="flex items-center gap-12 max-lg:gap-0 text-black text-base font-display">
            <a href="/" class="block px-4 py-2 rounded-3xl hover:bg-teal-50 hover:text-teal-500 transition-colors mx-8">Beranda</a>

            <!-- Dropdown Layanan -->
            <div class="relative group"
                x-data="{open: false}"
                @Click.outside="open = false">
                <button class="hover:text-teal-500 transition-colors flex items-center gap-1"
                    @Click="open = !open"
                    :aria-expanded="open"
                    aria-haspopup="true"
                    :class="open ? 'max-lg:text-teal-500' : ''">
                    Layanan
                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 256 256" class="transition-transform duration-300 group-hover:rotate-180 max-lg:rotate-180 max-lg:group-hover:rotate-360"
                        :class="open ? 'max-lg:rotate-360' : ''">
                        <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                    </svg>
                </button>

                <div class="absolute left-1/2 -translate-x-1/2 pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible z-50 max-lg:-translate-y-70 max-lg:left-0 max-lg:-translate-x-50"
                    :class="open && '!opacity-100 !visible'">
                    <div class="w-70 bg-white backdrop-blur-md rounded-2xl shadow-lg border border-white/20 py-2">
                        <?php foreach ($services as $service) { ?>
                            <?php
                            $serviceName = $service['service_name'];
                            $isavailable = $service['is_available'];
                            $jam = $service['hours'];
                            $label = 'Tutup';
                            $isDisabled = 'true';

                            if ($isavailable && '-' !== $jam) {
                                $label = '';
                                $isDisabled = 'false';
                            }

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
                                <button type="submit" class="block w-full px-4 py-2 text-left rounded-3xl hover:bg-teal-50 hover:text-teal-500 transition-colors disabled:bg-gray-100 disabled:rounded-none disabled:pointer-events-none "
                                    x-data="{isDisabled: <?php echo $isDisabled; ?>}"
                                    :disabled="isDisabled">
                                    <div class="w-full flex flex-row justify-between">
                                        <?php echo $serviceName; ?>
                                        <span class="px-4 text-gray-400"> <?php echo $label; ?></span>


                                    </div>
                                </button>
                            </form>
                        <?php } ?>
                        <div class=" flex items-center justify-start lg:hidden ">

                            <?php if (null !== portal_patient()) { ?>
                                <a href="/portal-pasien" class="block px-4 py-2 rounded-3xl hover:bg-teal-50 hover:text-teal-500 transition-colors ">Cek Riwayat</a>
                            <?php } else { ?>
                                <a href="/form-riwayat" class="block px-4 py-2 rounded-3xl hover:bg-teal-50 hover:text-teal-500 transition-colors ">Cek Riwayat</a>
                            <?php } ?>
                        </div>
                        <div class=" flex items-center justify-start lg:hidden ">
                            <a href="/kontak" class="block px-4 py-2 rounded-3xl hover:bg-teal-50 hover:text-teal-500 transition-colors ">Kontak</a>

                        </div>
                    </div>
                </div>
            </div>

            <div class=" w-35 flex items-center justify-center max-lg:hidden ">

                <?php if (null !== portal_patient()) { ?>
                    <a href="/portal-pasien" class="block px-4 py-2 rounded-3xl hover:bg-teal-50 hover:text-teal-500 transition-colors ">Cek Riwayat</a>
                <?php } else { ?>
                    <a href="/form-riwayat" class="block px-4 py-2 rounded-3xl hover:bg-teal-50 hover:text-teal-500 transition-colors ">Cek Riwayat</a>
                <?php } ?>
            </div>

        </nav>

        <!-- Tombol Kontak -->
        <a href="/kontak" class="smooth-corners-md max-lg:hidden rounded-3xl px-5 py-4 bg-teal-500 hover:bg-teal-600 text-white text-base font-display  transition-colors flex items-center gap-2">
            Kontak
            <svg width="24" height="24" fill="currentColor" viewBox="0 0 256 256">
                <path d="M222.37,158.46l-47.11-21.11-.13-.06a16,16,0,0,0-15.17,1.4,8.12,8.12,0,0,0-.75.56L134.87,160c-15.42-7.49-31.34-23.29-38.83-38.51l20.78-24.71c.2-.25.39-.5.57-.77a16,16,0,0,0,1.32-15.06l0-.12L97.54,33.64a16,16,0,0,0-16.62-9.52A56.26,56.26,0,0,0,32,80c0,79.4,64.6,144,144,144a56.26,56.26,0,0,0,55.88-48.92A16,16,0,0,0,222.37,158.46ZM176,208A128.14,128.14,0,0,1,48,80,40.2,40.2,0,0,1,82.87,40a.61.61,0,0,0,0,.12l21,47L83.2,111.86a6.13,6.13,0,0,0-.57.77,16,16,0,0,0-1,15.7c9.06,18.53,27.73,37.06,46.46,46.11a16,16,0,0,0,15.75-1.14,8.44,8.44,0,0,0,.74-.56L168.89,152l47,21.05h0s.08,0,.11,0A40.21,40.21,0,0,1,176,208Z"></path>
            </svg>
        </a>
    </div>
</div>