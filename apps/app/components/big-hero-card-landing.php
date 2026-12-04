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

    <section class="relative  lg:h-screen w-full flex  items-end max-lg:items-center p-20 pb-30 max-lg:justify-center">
        <!-- Background Image -->
        <img src="<?php echo $heroImage; ?>" alt="Hero Image" class="absolute inset-0 w-full h-full object-cover">
        <img src="/images/landing-card-valenia.webp" class="absolute  w-full max-w-110 max-lg:max-w-80 max-lg:hidden translate-x-160 max-lg:translate-x-90 bottom-12 max-lg:bottom-[25%] z-10 right-1/2">

        <!-- Overlay Gelap  -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- Konten Teks -->
        <div class="relative z-10   text-left text-white max-lg:text-center">
            <h1 class="text-8xl max-lg:text-7xl tracking-tight font-bold">
                <?php echo $heroTitle; ?>
            </h1>
            <h2 class="text-6xl max-lg:text-5xl font-bold mb-4">
                <?php echo $heroDesc; ?>
            </h2>
            <p class="text-lg mb-10">
                Daftar antrean, pantau giliran secara real time, dan lihat <br> riwayat kunjungan Anda dari satu aplikasi.
            </p>

            <!-- Tombol CTA  -->
            <?php if ($showCta) { ?>
                <div class="flex flex-row gap-4 max-lg:justify-center">
                    <?php if ($ctaPrimaryText) { ?>
                        <a href="<?php echo $ctaPrimaryLink; ?>" class="bg-teal-500 smooth-corners-lg  hover:bg-teal-700 text-white px-8 py-4 rounded-3xl font-bold text-lg transition-all transform hover:scale-105">
                            <?php echo $ctaPrimaryText; ?>
                        </a>
                    <?php } ?>

                    <?php if ($ctaSecondaryText) { ?>
                        <a href="<?php echo $ctaSecondaryLink; ?>" class="bg-white/10 smooth-corners-lg hover:bg-white/20 backdrop-blur-md text-white border border-white/30 px-8 py-4 rounded-3xl font-bold text-lg transition-all">
                            <?php echo $ctaSecondaryText; ?>
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </section>
<?php } ?>