<?php
$heroTitle = $heroTitle ?? 'Lorem adalah sahabat Pak Ipsum';
$heroDesc = $heroDesc ?? 'Deskripsi default website.';
$heroImage = $heroImage ?? '../assets/img/default-img.jpg';
$ctaPrimaryText = $ctaPrimaryText ?? 'Lorem';
$ctaPrimaryLink = $ctaPrimaryLink ?? '#';
$ctaSecondaryText = $ctaSecondaryText ?? 'Lorem';
$ctaSecondaryLink = $ctaSecondaryLink ?? '#';
$showCta = $showCta ?? true;
$page = $page ?? '';
?>

<?php if ('nonlanding' == $page) { ?>
    <section class="relative  md:h-[78vh] w-full flex items-end justify-center">
        <!-- Background Image -->
        <img src="<?php echo $heroImage; ?>" alt="Hero Image" class="absolute inset-0 w-full h-full object-cover">

        <!-- Overlay Gelap  -->
        <div class="absolute inset-0 bg-black/50"></div>

        <img src="/images/head-valenia.webp" class="absolute w-full max-w-sm -translate-y-44 max-lg:-translate-y-60">
        <div class="relative z-10 mx-auto px-6 my-14  text-center text-white font-display">
            
            <h1 class=" md:text-6xl lg:text-7xl font-extrabold font-display-expanded leading-tight">
                <?php echo $heroTitle; ?>
            </h1>
            <p class="text-lg md:text-2xl max-w-3xl mx-auto mb-10 opacity-90">
                <?php echo $heroDesc; ?>
            </p>

            <!-- Tombol CTA  -->
            <?php if ($showCta) { ?>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <?php if ($ctaPrimaryText) { ?>
                        <a href="<?php echo $ctaPrimaryLink; ?>" class="bg-teal-500 smooth-corners-lg  hover:bg-teal-700 text-white px-8 py-4 rounded-3xl font-bold text-lg transition-all transform hover:scale-105"

                        >
                            <?php echo $ctaPrimaryText; ?>
                        </a>
                    <?php } ?>

                    <?php if ($ctaSecondaryText) { ?>
                        <a href="<?php echo $ctaSecondaryLink; ?>" class="bg-white/10 smooth-corners-lg hover:bg-white/20 text-white border border-white/30 px-8 py-4 rounded-3xl font-bold text-lg transition-all">
                            <?php echo $ctaSecondaryText; ?>
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </section>


<?php } else { ?>

    <section class="relative min-h-screen lg:h-screen w-full flex  items-end max-lg:items-center p-6 sm:p-10 lg:p-20 lg:pb-30 max-lg:justify-center">
        <!-- Background Image -->
        <img src="<?php echo $heroImage; ?>" alt="Hero Image" class="absolute inset-0 w-full h-full object-cover">
        <img src="/images/landing-card-valenia.webp" class="absolute max-w-110   translate-x-160 bottom-12 z-10 right-1/2 max-lg:-translate-x-1/2 max-lg:left-1/2 max-lg:-top-4 max-lg:scale-75 max-lg:bottom-0">

        <!-- Overlay Gelap  -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- Konten Teks -->
        <div class="relative z-10 text-left text-white max-lg:text-center max-lg:mt-50">
            <h1 class="text-4xl sm:text-5xl lg:text-7xl xl:text-8xl tracking-tight font-bold">
                <?php echo $heroTitle; ?>
            </h1>
            <h2 class="text-2xl sm:text-3xl lg:text-5xl xl:text-6xl font-bold mb-4">
                <?php echo $heroDesc; ?>
            </h2>
            <p class="text-base lg:text-lg mb-6 lg:mb-10">
                Daftar antrean, pantau giliran secara real time, dan lihat <br class="max-lg:hidden"> riwayat kunjungan Anda dari satu aplikasi.
            </p>

            <!-- Tombol CTA  -->
            <?php if ($showCta) { ?>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 max-lg:justify-center max-lg:items-center">
                    <?php if ($ctaPrimaryText) { ?>
                        <a href="<?php echo $ctaPrimaryLink; ?>" class="bg-teal-500 smooth-corners-lg hover:bg-teal-700 text-white px-6 py-3 lg:px-8 lg:py-4 rounded-3xl font-bold text-base lg:text-lg text-center max-sm:w-full transition-all transform hover:scale-105">
                            <?php echo $ctaPrimaryText; ?>
                        </a>
                    <?php } ?>

                    <?php if ($ctaSecondaryText) { ?>
                        <a href="<?php echo $ctaSecondaryLink; ?>" class="bg-white/10 smooth-corners-lg hover:bg-white/20 backdrop-blur-md text-white border border-white/30 px-6 py-3 lg:px-8 lg:py-4 rounded-3xl font-bold text-base lg:text-lg text-center max-sm:w-full transition-all">
                            <?php echo $ctaSecondaryText; ?>
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </section>
<?php } ?>