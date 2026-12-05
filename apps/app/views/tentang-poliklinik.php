<?php

$heroImage = '/images/kontak.jpg';
$heroTitle = 'Tentang Poliklinik';
$heroDesc = 'Layanan Poliklinik Politeknik Negeri Malang';
$showCta = false;
$page = 'nonlanding';
?>
<div class="relative bg-cover bg-center bg-no-repeat " style="background-image: url('/images/background.png');">
    <div class="absolute inset-y-0 inset-x-0 bg-teal-100/60" aria-hidden="true"></div>

    <?php include __DIR__ . '/../components/header.php'; ?>
    <?php include __DIR__ . '/../components/cursor.php'; ?>
    <?php include __DIR__ . '/../components/big-hero-card-landing.php'; ?>

    <div class="relative w-full h-410 max-lg:h-auto max-lg:pb-16 overflow-hidden">

        <i class="ph ph-first-aid absolute max-lg:hidden text-7xl z-10 text-teal-500/30 left-1/2 -translate-x-140 top-[2%] -rotate-10"></i>



        <div class="relative flex top-25 mb-40 max-lg:mb-32 max-lg:px-4 items-center justify-center">
            <svg viewBox="0 0 200 200" class="absolute max-lg:hidden opacity-30 w-100   left-1/2 translate-x-50 bottom-[30%]">
                <path fill="#14B8A6" d="M38.5,-50.8C50.6,-44.2,61.5,-33.9,65.6,-21.3C69.6,-8.8,66.7,6,60.3,17.8C54,29.6,44.1,38.4,33.5,45.1C22.9,51.7,11.4,56.2,-3.3,60.7C-18,65.2,-35.9,69.7,-50.1,64.2C-64.3,58.6,-74.7,43.2,-71.8,28.8C-68.9,14.5,-52.6,1.4,-44.1,-11.1C-35.6,-23.6,-35,-35.4,-28.9,-43.9C-22.9,-52.5,-11.4,-57.7,0.9,-59C13.2,-60.2,26.4,-57.4,38.5,-50.8Z" transform="translate(100 100)" />
            </svg>
            <div class="w-full max-w-4xl    flex flex-row max-lg:flex-col items-center justify-center gap-18 max-lg:gap-6 p-8 max-md:p-5  rounded-4xl bg-gradient-to-br from-white/80 to-white/50 backdrop-blur-md border border-white/20">
                <img src="/images/kontak.jpg" alt="" class="h-75 max-lg:h-60 max-lg:w-full max-lg:object-cover rounded-2xl">
                <div class="w-95 h-75 max-lg:w-full max-lg:h-auto flex flex-col gap-6 ">
                    <h1 class="font-black text-3xl max-md:text-2xl text-slate-900 tracking-tight">Siap Melayani Civitas Polinema</h1>
                    <p class="text-sm text-justify">Poliklinik Politeknik Negeri Malang hadir sebagai fasilitas kesehatan yang memberikan pelayanan medis dasar bagi mahasiswa, dosen, dan tenaga kependidikan.</p>
                    <p class="text-sm text-justify">Dengan dukungan tenaga kesehatan profesional, kami berkomitmen menghadirkan layanan yang cepat, ramah, dan mudah diakses melalui sistem antrean yang terintegrasi.</p>
                    <div class="flex flex-row max-sm:flex-wrap gap-2">
                        <span class="w-28 h-8 text-sm flex justify-center items-center font-medium rounded-full border transition-colors bg-blue-100 text-blue-800 border-gray-300">
                            Poli Umum
                        </span>
                        <span class="w-28 h-8 text-sm flex justify-center items-center font-medium rounded-full border transition-colors bg-green-100 text-green-800 border-gray-300">
                            Poli Gigi
                        </span>
                        <span class="w-28 h-8 text-sm flex justify-center items-center font-medium rounded-full border transition-colors bg-purple-100 text-purple-800 border-gray-300">
                            Konseling
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <i class="ph ph-bed absolute max-lg:hidden text-5xl z-10 text-teal-500/30 left-1/2 -translate-y-5 -translate-x-50 -rotate-15""></i>
        <i class=" ph ph-first-aid-kit absolute max-lg:hidden text-6xl z-10 text-teal-500/30 left-1/2 -translate-y-5 translate-x-30 rotate-10"></i>

        <h2 class="relative text-center text-teal-700  text-lg font-medium">Prinsip Kami</h2>

        <div class="relative flex items-center w-[65vw] max-lg:w-[90vw] mx-auto  mb-10 z-10">
            <hr class="flex-1 border-t-3 border-teal-700 rounded">
            <span class="px-4 max-sm:px-2 text-teal-700  text-5xl max-md:text-3xl font-black tracking-tight">Nilai layanan</span>
            <hr class="flex-1 border-t-3 border-teal-700 rounded">
        </div>


        <div class="relative flex flex-row max-lg:flex-col gap-6 items-center justify-center mb-15 max-lg:px-6 z-10">
            <div class="flex flex-col gap-2 p-6 w-75 h-50 max-lg:w-full max-lg:max-w-sm max-lg:h-auto bg-white rounded-2xl border border-teal-500">
                <div class="flex w-10 h-10 rounded-full bg-teal-500 items-center justify-center text-white text-lg font-medium">01</div>
                <h6 class="text-teal-500 text-lg font-medium">Ramah & Peduli</h6>
                <p>Setiap pasien diperlakukan dengan empati dan rasa hormat.</p>
            </div>
            <div class="flex flex-col gap-2 p-6 w-75 h-50 max-lg:w-full max-lg:max-w-sm max-lg:h-auto bg-white rounded-2xl border border-teal-500">
                <div class="flex w-10 h-10 rounded-full bg-teal-500 items-center justify-center text-white text-lg font-medium">02</div>
                <h6 class="text-teal-500 text-lg font-medium">Cepat & Tepat</h6>
                <p>Antrean yang jelas dan penanganan medis yang sigap.</p>
            </div>

            <div class="flex flex-col gap-2 p-6 w-75 h-50 max-lg:w-full max-lg:max-w-sm max-lg:h-auto bg-white rounded-2xl border border-teal-500">
                <div class="flex w-10 h-10 rounded-full bg-teal-500 items-center justify-center text-white text-lg font-medium">03</div>
                <h6 class="text-teal-500 text-lg font-medium">Kompeten & Terpercaya</h6>
                <p>Tenaga kesehatan berkompeten dengan standar layanan yang jelas.</p>
            </div>
        </div>


        <i class="ph ph-heartbeat absolute max-lg:hidden text-7xl z-10 text-teal-500/30 left-1/2 translate-x-100 -rotate-20"></i>
        <i class="ph ph-stethoscope absolute max-lg:hidden text-8xl z-10 text-teal-500/30 left-1/2 translate-x-115 rotate-30"></i>

        <div class="relative  mb-10 mx-auto w-full max-w-6xl max-lg:px-6">
            <h2 class="  text-teal-700  text-lg font-medium">Arah Kami</h2>
            <span class=" text-teal-700  text-5xl max-md:text-3xl font-black tracking-tight">Visi & Misi</span>

        </div>


        <div class="relative flex flex-row max-lg:flex-col max-lg:items-center gap-30 max-lg:gap-10 max-lg:px-6 justify-center">
            <div class="flex flex-col gap-6 max-lg:w-full max-lg:items-center">
                <div class="flex flex-col gap-2 p-6 w-120 h-55 max-lg:w-full max-lg:max-w-120 max-lg:h-auto bg-white rounded-2xl border border-teal-500">
                    <div class="flex w-12 h-12 rounded-2xl bg-teal-500 items-center justify-center text-white text-lg font-medium">
                        <i class="ph ph-shield-check text-white text-3xl"></i>
                    </div>
                    <h6 class="text-teal-500 text-2xl font-medium tracking-tight">Visi</h6>
                    <p>Menjadi poliklinik kampus yang unggul, terpercaya, dan berorientasi pada kesehatan serta kesejahteraan seluruh civitas akademika.</p>
                </div>

                <div class="flex flex-col gap-2 p-6 w-120 h-75 max-lg:w-full max-lg:max-w-120 max-lg:h-auto bg-teal-500 rounded-2xl">
                    <div class="flex w-12 h-12 rounded-2xl bg-white items-center justify-center text-white text-lg font-medium">
                        <i class="ph ph-target text-teal-500 text-3xl"></i>
                    </div>
                    <h6 class="text-white text-2xl font-medium tracking-tight">Misi</h6>
                    <ol class="list-decimal pl-5 text-white">
                        <li>Memberikan pelayanan kesehatan yang cepat dan berkualitas.</li>
                        <li>Mengembangkan sistem layanan digital yang mudah diakses.</li>
                        <li>Meningkatkan kesadaran hidup sehat di lingkungan kampus.</li>

                    </ol>
                </div>

            </div>
            <img src="/images/shade.webp" alt="" class="max-lg:hidden w-90 scale-220 h-full  translate-y-30 z-1">



        </div>





    </div>




</div>
<?php include __DIR__ . '/../components/footer.php'; ?>