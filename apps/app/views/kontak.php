<?php

$heroImage = '/images/kontak.jpg';
$heroTitle = 'Kontak Poliklinik';
$heroDesc = 'Layanan Poliklinik Politeknik Negeri Malang';
$page = 'nonlanding';
$showCta = false;
$location = $location ?? ['embed_url' => ''];
$call_centers = $call_centers ?? [];
?>

<?php include __DIR__ . '/../components/header.php'; ?>
<?php include __DIR__ . '/../components/cursor.php'; ?>
<?php include __DIR__ . '/../components/big-hero-card-landing.php'; ?>


<div class="relative bg-cover bg-center bg-no-repeat" style="background-image: url('/images/background.png');">

    <section class="flex items-center justify-center max-lg:px-4 max-lg:pb-16">
        <div
            class="-translate-y-15 w-205 max-w-full min-h-120 max-md:min-h-80 max-md:translate-y-10 h-auto rounded-4xl bg-gradient-to-br from-white/80 to-white/60 backdrop-blur-[10px] overflow-hidden"
            style="box-shadow: -10px 15px 10px 0 rgba(0,0,0,0.1);">

            <div
                class="relative h-[400px] max-md:h-[300px] w-full"
                x-data
                @mouseenter="$dispatch('cursor-hide')"
                @mouseleave="$dispatch('cursor-show')">
                <iframe
                    src="<?php echo htmlspecialchars($location['embed_url']); ?>"
                    class="h-full w-full border-0"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>


            <div class="grid grid-cols-3 gap-6 max-md:gap-2 px-8 max-md:px-3 py-6 md:grid-cols-3">
                <?php foreach ($call_centers as $cc) { ?>
                    <div class="flex items-center max-md:flex-col max-md:text-center justify-center gap-4 max-md:gap-2">
                        <i class="ph ph-phone-call text-4xl max-md:text-3xl text-teal-700"></i>
                        <div>
                            <p class="text-sm max-md:text-xs font-medium text-teal-700"><?php echo htmlspecialchars($cc['label'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <p class="text-xs max-md:text-[10px] tracking-wider text-slate-500 max-md:break-words"><?php echo htmlspecialchars($cc['number'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>



<?php include __DIR__ . '/../components/footer.php'; ?>