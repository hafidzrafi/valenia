<?php

/**
 * Home page (VALENIA-29) — standalone full page served at "/".
 *
 * IMPORTANT: this is a complete <html> document, not a content partial. Render
 * it via render(app_path('app/views/home.php'), [...]) from the route. Do NOT use
 * view('home'), which would wrap it in layout.php and emit two <html> documents.
 */
$patient = $patient ?? [];
$active = $active ?? null;
$selected = $selected ?? $active;
$history = $history ?? [];
$boards = $boards ?? [];
$flash = $flash ?? null;
$isform = true;

$patientName = (string) ($patient['full_name'] ?? '-');
$identityNumber = (string) ($patient['identity_number'] ?? '-');
$identityType = (string) ($patient['identity_type'] ?? '-');
$activeQueue = isset($active['queue_code']) ? (string) $active['queue_code'] : '—';
$activeService = (string) ($active['service_name'] ?? '-');
$activeDate = isset($active['created_at']) ? date('d M Y', strtotime((string) $active['created_at'])) : '-';
$activeTime = isset($active['created_at']) ? date('H:i', strtotime((string) $active['created_at'])) . ' WIB' : '-';
$activeStatus = (string) ($active['status'] ?? '');
$activeTicketToken = (string) ($active['ticket_token'] ?? '');
$activeQrSvg = '' !== $activeTicketToken ? ticket_qr_svg($activeTicketToken, 128) : null;

$selectedQueue = isset($selected['queue_code']) ? (string) $selected['queue_code'] : '—';
$selectedService = (string) ($selected['service_name'] ?? '-');
$selectedDate = isset($selected['created_at']) ? date('d M Y', strtotime((string) $selected['created_at'])) : '-';
$selectedTime = isset($selected['created_at']) ? date('H:i', strtotime((string) $selected['created_at'])) . ' WIB' : '-';
$selectedStatus = (string) ($selected['status'] ?? '');
$selectedIsActive = (bool) ($selected['is_active'] ?? false);
$selectedTicketToken = (string) ($selected['ticket_token'] ?? '');
$selectedQrSvg = $selectedIsActive && '' !== $selectedTicketToken
    ? ticket_qr_svg($selectedTicketToken, 128)
    : null;

$statusMap = [
    'menunggu' => ['positive', 'Menunggu'],
    'dilayani' => ['negative', 'Dilayani'],
    'selesai' => ['positive', 'Selesai'],
    'batal' => ['disabled', 'Dibatalkan'],
    'closed' => ['closed', 'Terlambat'],
    'expired' => ['disabled', 'Kedaluwarsa'],
];

$progressSteps = match ($activeStatus) {
    'menunggu' => ['done', 'current', 'wait', 'wait'],
    'dilayani' => ['done', 'done', 'current', 'wait'],
    'selesai' => ['done', 'done', 'done', 'done'],
    'batal' => ['done', 'done', 'wait', 'wait'],
    'expired' => ['done', 'done', 'wait', 'wait'],
    default => ['current', 'wait', 'wait', 'wait'],
};

$heroImage = '/images/portalpasien.webp';
$heroTitle = 'Portal Pasien';
$heroDesc = 'Pantau status antrean dan riwayat kunjungan Poliklinik VALENIA';
$showCta = false;
$page = 'nonlanding';
?>
<?php include __DIR__ . '/../components/header.php'; ?>
<?php include __DIR__ . '/../components/cursor.php'; ?>

<div class="overflow-hidden">
    <?php include __DIR__ . '/../components/big-hero-card-landing.php'; ?>
</div>

<div class="relative  min-h-screen bg-cover bg-center bg-no-repeat overflow-hidden" style="background-image: url('/images/background.png');">

    <div class="absolute inset-y-0 inset-x-0 bg-teal-100/60" aria-hidden="true"></div>


    <?php if (null !== $flash) { ?>
        <p class="mx-auto mt-4 w-fit rounded-2xl bg-emerald-50 px-4 py-2 text-sm text-emerald-700"><?php echo e($flash); ?></p>
    <?php } ?>
    <div class="w-full h-130 flex items-center justify-center flex-row gap-8 max-lg:flex-col max-lg:h-200 max-lg:gap-0">
        <div
            class=" min-h-100 pl-8 pr-8 smooth-corners-md rounded-4xl bg-gradient-to-br from-white/80 to-white/60 backdrop-blur-[10px] border-2 border-gray-400 max-lg:scale-80 max-lg:-mb-10"
            style="box-shadow: 10px 15px 10px 0 rgba(0,0,0,0.1);">
            <h1 class="text-[32px] pt-5 flex justify-center -mb-2.5 font-bold text-slate-900">Antrean Aktif</h1>
            <div class="flex flex-row justify-center items-center mt-10 gap-8">
                <div class="flex h-34 w-34 items-center justify-center rounded-2xl bg-white p-1">
                    <?php if (null !== $activeQrSvg) { ?>
                        <?php echo $activeQrSvg; ?>
                    <?php } else { ?>
                        <i class="ph ph-ticket text-[64px] text-teal-500"></i>
                    <?php } ?>
                </div>

                <div class="flex justify-end  gap-4">
                    <div class="flex flex-col -translate-y-2 gap-1">
                        <p class="text-[32px] font-black font-display-expanded text-right text-slate-900"><?php echo e($activeQueue); ?></p>
                        <p class="text-sm  text-black text-right"><?php echo e($patientName); ?></p>
                        <p class="text-sm  text-black text-right"><?php echo e($activeService); ?></p>
                        <p class="text-sm  text-black text-right"><?php echo e($activeDate); ?></p>
                        <p class="text-sm  text-black text-right"><?php echo e($activeTime); ?></p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col justify-center items-center">
                <p class="flex justify-center mt-8 text-[14px]"><?php echo null === $active ? 'Tidak ada antrean aktif hari ini.' : 'Tunjukkan QR Code saat periksa di poliklinik'; ?></p>
                <?php if (null !== $active) { ?>
                    <a href="/muncul-qr?download=1" class="w-[148px] h-[48px] mt-6 smooth-corners-md rounded-3xl bg-teal-500 flex flex-row gap-2 items-center justify-center hover:bg-teal-700">
                        <p class="text-base font-medium text-white">Unduh</p>
                        <i class="ph ph-download-simple text-white text-[18px]"></i>
                    </a>
                <?php } ?>
            </div>
        </div>


        <div
            class="w-130 h-100 rounded-4xl smooth-corners-md bg-gradient-to-br from-white/80 to-white/60 backdrop-blur-[10px] flex flex-col justify-start border-2 border-gray-400 px-12 pt-10 max-lg:scale-68"
            style="box-shadow: 10px 15px 10px 0 rgba(0,0,0,0.1);">
            <div class="flex w-full items-start justify-between gap-6">
                <div class="min-w-0 pt-1">
                    <h1 class="truncate text-[24px] font-medium leading-tight text-slate-900"
                        title="<?php echo e($patientName); ?>"><?php echo e($patientName); ?></h1>

                    <div class="mt-5 border-t border-gray-400 pt-3">
                        <p class="text-sm text-black"><?php echo e($identityType); ?></p>
                        <p class="text-sm text-black"><?php echo e($identityNumber); ?></p>
                        <div class="mt-3"><?php
                                            $status_tag = 'positive';
                                            $label_tag = 'Aktif';

                                            include __DIR__ . '/../components/tag.php'; ?>
                        </div>
                    </div>
                </div>

                <div class="h-[120px] w-[120px] shrink-0 rounded-full border border-gray-400 bg-[url(/images/guest.png)] bg-cover bg-center "></div>
            </div>

            <div class="mt-7 w-full border-t border-gray-400 pt-3">
                <p class="text-black font-medium">Progres Antrean Aktif</p>
            </div>

            <div class=" flex flex-row gap-10 items-center justify-center h-15 w-100 mt-6">
                <?php foreach ([1, 2, 3, 4] as $index) { ?>
                    <?php if ($index > 1) { ?>
                        <span class=" w-[42px] h-[1px] bg-gray-500"></span>
                    <?php } ?>

                    <div class="flex justify-center items-center">
                        <?php
                        $status_step = $progressSteps[$index - 1];
                        $step_text = (string) $index;

                        include __DIR__ . '/../components/step.php'; ?>
                    </div>
                <?php } ?>

            </div>
            <div class=" flex flex-row gap-10 -translate-x-2">
                <p class=" flex-grow  text-xs font-medium   text-black">
                    Terdaftar
                </p>
                <p class=" flex-grow  text-xs font-medium  text-black">
                    Menunggu
                </p>
                <p class=" flex-grow  text-xs font-medium  text-black">
                    Dilayani
                </p>
                <p class=" flex-grow  text-xs font-medium translate-x-4 text-black">
                    Selesai
                </p>
            </div>

        </div>

    </div>

    <section aria-label="Sedang dilayani" class="flex flex-col relative w-full mt-5 mx-auto  bg-slate-900/70 items-center pt-15 pb-12">
        <h1 class="text-4xl flex justify-center font-black font-display-expanded text-white mt-5">Sedang Dilayani</h1>

        <div id="served-boards"
            hx-get="/portal-boards"
            hx-trigger="every 10s"
            hx-swap="innerHTML"
            class="mt-10">
            <?php include __DIR__ . '/partials/served-boards.php'; ?>
        </div>
        <p class="mt-6 text-sm text-white/80">Nomor yang dilayani saat ini per poli</p>
    </section>

    <section aria-label="Riwayat kunjungan" class="flex flex-col relative w-full mt-0 mx-auto  bg-slate-900/70 items-center pt-12 pb-15 px-4 md:px-2 border-t border-white/10">
        <h1 class="text-4xl max-sm:text-3xl text-center flex justify-center font-black font-display-expanded text-white mt-5">Riwayat Kunjungan</h1>


        <div class="grid grid-cols-1 gap-6 md:grid-cols-3 w-full max-w-5xl mx-auto mt-40 max-md:mt-24">
            <div class="flex flex-col gap-3 space-y-2 md:col-span-2 min-w-0">
                <div class="flex flex-col gap-3 items-center justify-start rounded-3xl bg-gradient-to-br from-white/80 to-white/60 backdrop-blur-[20px] border border-gray-300/50 p-6 max-sm:p-3 shadow-sm min-h-[324px]">

                    <?php if ([] === $history) { ?>
                        <p class="text-sm text-gray-600">Belum ada riwayat kunjungan.</p>
                    <?php } ?>

                    <?php foreach ($history as $visit) { ?>
                        <?php
                        [$status_tag, $label_tag] = $statusMap[$visit['status']] ?? ['disabled', ucfirst((string) $visit['status'])];
                        $isSelected = is_array($selected) && (string) $selected['id'] === (string) $visit['id'];
                        ?>
                        <a href="/portal-pasien?visit=<?php echo e((string) $visit['id']); ?>"
                            class="grid grid-cols-4 items-center px-8 max-md:px-4 max-md:gap-1 h-15 w-130 max-md:w-full rounded-3xl no-underline transition-colors border bg-white shadow-[0_2px_8px_rgba(30,60,55,0.08)] <?php echo $isSelected ? 'border-teal-500 ring-1 ring-teal-500' : 'border-gray-200 hover:border-teal-400'; ?>">
                            <div class="flex min-w-0 flex-col gap-0.5 leading-tight">
                                <p class="truncate text-lg max-sm:text-sm font-medium text-black"><?php echo e($visit['service_name']); ?></p>
                                <p class="text-xs max-sm:text-[10px] font-medium text-slate-500"><?php echo e($visit['queue_code'] ?? ''); ?></p>
                            </div>
                            <p class="text-sm max-sm:text-[11px] font-medium text-black text-center"><?php echo e(date('d M Y', strtotime((string) $visit['created_at']))); ?></p>
                            <p class="text-sm max-sm:text-[11px] font-medium text-black text-center"><?php echo e(date('H:i', strtotime((string) $visit['created_at']))); ?> WIB</p>
                            <div class="flex justify-end scale-90 max-sm:scale-75 max-sm:origin-right">
                                <?php include __DIR__ . '/../components/tag.php'; ?>
                            </div>
                        </a>
                    <?php } ?>

                </div>

                <?php
                $pagination = $pagination ?? ['page' => 1, 'per_page' => 5, 'total' => count($history), 'pages' => 1];
                $selectedVisitId = $selectedVisitId ?? null;

                $pagerLink = static function (int $target) use ($selectedVisitId): string {
                    $query = ['page' => (string) $target];

                    if (is_string($selectedVisitId) && '' !== $selectedVisitId) {
                        $query['visit'] = $selectedVisitId;
                    }

                    return '/portal-pasien?' . http_build_query($query);
                };
                ?>

                <div class="rounded-3xl bg-gradient-to-br from-white/80 to-white/60 backdrop-blur-[20px] border border-gray-300/50 p-4 shadow-sm flex flex-row max-sm:flex-col items-center justify-center space-x-2 max-sm:space-x-0 max-sm:gap-3">

                    <input type="text" id="filter" name="filter" placeholder="Cari..."
                        class="w-50 max-sm:w-full text-xs  text-left bg-transparent p-2 smooth-corners-lg rounded-2xl mr-8 max-sm:mr-0  border-[1.5px] border-gray-500 focus:outline-none focus:border-teal-500 focus:bg-teal-100/50 hover:bg-teal-100/50 ">

                    <div class="flex flex-wrap justify-center items-center space-x-2 max-sm:space-x-0 max-sm:gap-2 text-sm font-medium">
                        <!-- Previous button -->
                        <a
                            href="<?php echo e($pagerLink(max(1, $pagination['page'] - 1))); ?>"
                            aria-label="Halaman sebelumnya"
                            class="w-9 h-9 flex items-center justify-center rounded-[8px] border border-gray-500 hover:bg-teal-100 active:bg-teal-400/50 active:border-teal-500 transition-colors <?php echo $pagination['page'] <= 1 ? 'opacity-40 pointer-events-none' : ''; ?>">
                            <i class="ph ph-caret-left text-[18px]"></i>
                        </a>

                        <!-- number -->
                        <?php for ($pagerPage = 1; $pagerPage <= $pagination['pages']; ++$pagerPage) { ?>
                            <a
                                href="<?php echo e($pagerLink($pagerPage)); ?>"
                                aria-label="Halaman <?php echo $pagerPage; ?>"
                                class="w-9 h-9 flex items-center justify-center rounded-[8px] border transition-colors <?php echo $pagerPage === $pagination['page'] ? 'bg-teal-400/50 text-white border-teal-500' : 'border-gray-500 hover:bg-teal-100'; ?>">
                                <?php echo $pagerPage; ?>
                            </a>
                        <?php } ?>

                        <!-- Next button -->
                        <a
                            href="<?php echo e($pagerLink(min($pagination['pages'], $pagination['page'] + 1))); ?>"
                            aria-label="Halaman berikutnya"
                            class="w-9 h-9 flex items-center justify-center rounded-[8px] border border-gray-500 hover:bg-teal-100 active:bg-teal-400/50 active:border-teal-500 transition-colors <?php echo $pagination['page'] >= $pagination['pages'] ? 'opacity-40 pointer-events-none' : ''; ?>">
                            <i class="ph ph-caret-right text-[18px]"></i>
                        </a>
                    </div>

                </div>
            </div>





            <div class="flex flex-col items-center rounded-3xl bg-gradient-to-br from-white/80 to-white/60 backdrop-blur-[20px] border border-gray-300/50 p-4 shadow-md min-h-[400px] min-w-70 max-md:min-w-0">
                <?php [$selectedTag, $selectedLabel] = $statusMap[$selectedStatus] ?? ['disabled', 'Tidak aktif']; ?>
                <h1 data-testid="selected-visit-service" class="text-2xl max-sm:text-xl text-center flex justify-center font-bold text-slate-900">
                    <?php echo e(null === $selected ? 'Pilih riwayat kunjungan' : $selectedService); ?>
                </h1>

                <?php if (null !== $selected) { ?>
                    <p data-testid="selected-visit-code" class="mt-1 text-sm font-medium text-slate-500"><?php echo e($selectedQueue); ?></p>
                <?php } ?>

                <div class="flex flex-col items-center">
                    <div class="flex h-40 w-40 items-center justify-center rounded-2xl bg-white p-1">
                        <?php if (null !== $selectedQrSvg) { ?>
                            <?php echo $selectedQrSvg; ?>
                        <?php } else { ?>
                            <i class="ph ph-clock text-[72px] text-teal-500"></i>
                        <?php } ?>
                    </div>

                    <?php if (null !== $selected) { ?>
                        <div data-testid="selected-visit-status" class="mt-4">
                            <?php $status_tag = $selectedTag;
                            $label_tag = $selectedLabel;

                            include __DIR__ . '/../components/tag.php'; ?>
                        </div>
                    <?php } ?>

                    <div class="mt-4 w-full border-t border-gray-400"></div>
                </div>
                <?php if (null !== $selected) { ?>
                    <p class="text-sm mt-4 text-black text-center"><?php echo e($selectedDate); ?></p>
                    <p class="text-sm text-black text-center"><?php echo e($selectedTime); ?></p>
                <?php } else { ?>
                    <p class="text-sm mt-4 text-black text-center">Klik salah satu riwayat untuk melihat detail.</p>
                <?php } ?>

                <div class="flex flex-row items-center justify-center gap-4"
                    x-data="{ open: false }">

                    <?php if (null !== $selected && 'menunggu' === $selectedStatus && $selectedIsActive) { ?>
                        <button type="button" class="w-[105px] h-[40px] font-medium mt-6 smooth-corners-md rounded-3xl border-2 border-amber-500 bg-white/80 text-amber-500 flex items-center justify-center hover:bg-amber-500 hover:text-white"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-haspopup="true">
                            Batal
                        </button>
                        <template x-teleport="body">
                            <div class="fixed inset-0 z-50 opacity-0 invisible transition-all duration-200 flex items-center justify-center bg-black/70 backdrop-blur-2xl"
                                :class="open && 'opacity-100! visible!'">
                                <div class="relative w-full max-sm:w-[calc(100%-2rem)] max-w-lg h-80 max-sm:h-auto max-sm:pb-8 rounded-4xl bg-white overflow-hidden flex flex-col items-center">
                                    <h1 class="text-5xl max-sm:text-3xl max-sm:text-center max-sm:px-4 font-bold tracking-tight py-8 text-red-500">Batalkan Antrean?</h1>
                                    <p class="text-base text-center px-8 max-sm:px-6">Apakah Anda yakin ingin membatalkan antrean ini? Tindakan ini tidak dapat dibatalkan dan nomor antrean Anda akan otomatis terhapus dari sistem.</p>
                                    <div class="flex flex-row items-center justify-center gap-4 mt-6">
                                        <button type="button" class="w-34 h-14 mt-6 rounded-full border-2 border-teal-500 bg-white/80 text-teal-500 flex items-center justify-center hover:bg-teal-500 hover:text-white"
                                            @click="open = !open">Batal</button>

                                        <form method="POST" action="/portal-batal">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="visit_id" value="<?php echo e((string) $selected['id']); ?>">
                                            <button type="submit" class="w-34 h-14 mt-6 smooth-corners-md rounded-full bg-red-500 text-white flex items-center justify-center hover:bg-red-700">
                                                <p class="font-medium">Lanjutkan</p>
                                            </button>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </template>
                    <?php } ?>

                    <?php if (null !== $selectedQrSvg) { ?>
                        <a href="/muncul-qr?download=1" class="w-[105px] h-[40px] mt-6 rounded-3xl bg-teal-500 flex flex-row gap-2 items-center justify-center hover:bg-teal-700">
                            <p class="font-medium text-white">Unduh</p>
                            <i class="ph ph-download-simple text-white text-[18px]"></i>
                        </a>
                    <?php } ?>

                </div>

                <form method="POST" action="/portal-keluar" class="mt-6">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-sm font-medium text-gray-500 hover:text-teal-600 hover:underline">Keluar portal</button>
                </form>



            </div>
        </div>

    </section>

</div>


<?php include __DIR__ . '/../components/footer.php'; ?>

<!-- can yall convert this into alpinejs? i found this code on stackoverflow QNA -->
<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        var scrollpos = sessionStorage.getItem('scrollpos');
        if (scrollpos) {
            window.scrollTo({
                top: parseInt(scrollpos),
                behavior: 'instant'
            });
            sessionStorage.removeItem('scrollpos');
        }
    });

    window.addEventListener("beforeunload", function(e) {
        sessionStorage.setItem('scrollpos', window.scrollY);
    });
</script>

<?php
/*

save code for make a modal

<?php if (null !== $selected && 'menunggu' === $selectedStatus && $selectedIsActive) { ?>
                        <form method="POST" action="/portal-batal"
                            onsubmit="return confirm('Batalkan antrean ini?')">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="visit_id" value="<?php echo e((string) $selected['id']); ?>">
                            <button type="submit" class="w-[105px] h-[40px] mt-6 smooth-corners-md rounded-3xl border-2 border-amber-500 bg-white/80 text-amber-500 flex items-center justify-center hover:bg-amber-500 hover:text-white">
                                <p class="font-medium ">Batal</p>
                            </button>
                        </form>
                    <?php } ?>

*/

?>