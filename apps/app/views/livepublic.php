<?php

/** @var list<array<string, mixed>> $visits */

/*
saving this code for now
<?php if ([] === $visits) { ?>
                    <span class="text-xl text-center text-slate-600 w-full">Belum</span>
                <?php } else { ?>
                    <div class="relative z-10 flex items-center justify-center m-4 overflow-y-auto [scrollbar-color:var(--color-teal-500)_transparent]">
                <div class="grid grid-cols-7 my-auto m-6 max-lg:grid-cols-5 gap-4 w-full max-w-285">
                    <?php foreach ($visits as $row) { ?>
                        <div class="w-34 h-24  bg-white/65 rounded-3xl flex items-center justify-center">
                            <h1 class="text-2xl font-black tracking-wide text-slate-600 "><?php echo e((string) ($row['queue_code'] ?? '')); ?></h1>
                        </div>
                    <?php } ?>
                </div>
            </div>
                <?php } ?>



*/

?>

<div class="relative bg-cover bg-center bg-no-repeat" style="background-image: url('/images/background.png');">
    <div class="absolute inset-y-0 inset-x-0 bg-teal-100/60" aria-hidden="true"></div>


    <div class="relative w-full h-screen flex items-center justify-center overflow-hidden">
        <div class="fixed bottom-[88%] z-50 max-w-full lg:w-auto h-20 px-8 bg-gradient-to-br from-white/90 to-white/60 rounded-full shadow-md shadow-gray-500 backdrop-blur-xl flex justify-between items-center">
            <div class="relative flex items-center gap-3">

                <a href="/" class="flex flex-row gap-2">
                    <div class="size-16 relative">
                        <img src="/images/valenia-logo.svg" alt="Logo Perusahaan" class=" object-contain" />
                    </div>
                    <span class="max-md:hidden text-teal-500 text-2xl font-light font-stretch:expanded font-display tracking-wider translate-y-4">
                        VALENIA
                    </span>
                </a>
            </div>

            <div class="flex items-center">
                <a href="/" class="block px-4 py-2 rounded-3xl hover:bg-teal-50 hover:text-teal-500 transition-colors mx-8">Kembali</a>
            </div>

        </div>



        <div class="relative w-full h-full    max-w-[80%] max-h-[85%] bg-white/30 border-2 border-white/40 backdrop-blur-lg rounded-2xl flex flex-col gap-4 justify-start items-center overflow-hidden">
            <section aria-label="Sedang dilayani" class="flex flex-col relative w-full  mx-auto  bg-slate-900/70 items-center pt-15 pb-12">
                <h1 class="text-4xl flex justify-center font-black font-display-expanded text-white">Nomor yang dilayani saat ini</h1>

                <div id="served-boards"
                    hx-get="/portal-boards"
                    hx-trigger="every 10s"
                    hx-swap="innerHTML"
                    class="mt-10">
                    <?php include __DIR__ . '/partials/served-boards.php'; ?>
                </div>
            </section>
            <h1 class=" text-3xl left-0 text-teal-700 font-bold w-full max-w-5xl mx-auto mt-4">Nomor antrean yang akan dilayani</h1>
            <?php
            $activeVisits = array_filter($visits, fn($row) => ('selesai' !== (string)($row['status'] ?? '')));
            ?>
            <?php if ([] === $activeVisits) { ?>
                <span class="text-xl text-center text-slate-600 w-full mt-4">Belum ada antrean hari ini.</span>
            <?php } else { ?>

                <div class="relative z-10 flex items-center justify-center m-4 overflow-y-auto [scrollbar-color:var(--color-teal-500)_transparent]">
                    <div class="grid grid-cols-6 my-auto m-6 max-lg:grid-cols-4 gap-4 w-full max-w-285">
                        <?php foreach ($activeVisits as $row) { ?>
                            <?php
                            $status = (string) $row['status'];
                            ?>

                            <?php if ('selesai' !== $status) { ?>
                                <div class="w-34 h-24  bg-white/65 rounded-3xl flex items-center justify-center">
                                    <h1 class="text-2xl font-black tracking-wide text-teal-700"><?php echo e((string) ($row['queue_code'] ?? '')); ?></h1>
                                </div>
                            <?php } ?>

                        <?php } ?>
                       
                    </div>
                </div>
            <?php } ?>

        </div>

        <img src="/images/shade.webp" class="absolute  left-[71%] bottom-[2%] w-[35vw]">
        <img src="/images/landing-card-valenia.webp" class="absolute  right-[78%] bottom-[2%] w-[23vw]">
    </div>
</div>

<?php include __DIR__ . '/../components/cursor.php'; ?>