<?php

/**
 * Home page (VALENIA-29) — standalone full page served at "/".
 *
 * IMPORTANT: this is a complete <html> document, not a content partial. Render
 * it via render(app_path('app/views/home.php'), [...]) from the route. Do NOT use
 * view('home'), which would wrap it in layout.php and emit two <html> documents.
 */
$isform = true;
$old = $old ?? [];
$error = $error ?? null;

?>

<?php include __DIR__.'/../components/cursor.php'; ?>


<div class="relative bg-cover bg-center bg-no-repeat" style="background-image: url('/images/background.png');">
    <div class="absolute inset-y-0 inset-x-0 bg-teal-100/60" aria-hidden="true"></div>

    <div class="relative w-full  min-h-screen flex flex-col items-center justify-center">
        <div
            class=" w-[340px] min-h-[480px] rounded-3xl bg-gradient-to-br from-white/80 to-white/60 backdrop-blur-[10px]  px-6 pb-8"
            style="box-shadow: -10px 15px 10px 0 rgba(0,0,0,0.1);">

            <h1 class="text-3xl pt-6 flex justify-center font-bold text-slate-900">Portal Pasien</h1>
            <p class="text-sm text-center mt-3">Masukkan NIM/NIP dan tanggal lahir <br> untuk cek riwayat</p>

            <?php if (null !== $error) { ?>
                <p class="mt-4 rounded-2xl bg-red-50 px-4 py-2 text-center text-sm text-red-600"><?php echo e($error); ?></p>
            <?php } ?>

            <form class="flex flex-col gap-2 items-center mt-6" method="POST" action="/portal-pasien">

                <?php echo csrf_field(); ?>

                <div class="flex flex-col justify-start items-start flex-grow-0 flex-shrink-0 w-[250px] relative gap-1"
                    x-data="{ 
                                nimNip: localStorage.getItem('nim_nip') || '', 
                                touched: false, 
                                isValid: true 
                                }">
                    <label for="nim_nip" class="flex-grow-0 flex-shrink-0 text-sm font-medium text-left text-black">NIM / NIP</label>
                    <div class="flex justify-start items-center self-stretch flex-grow-0 flex-shrink-0 relative overflow-hidden gap-2"
                        :class="{
                                     'border-gray-500': !touched,
                                     'border-red-500': touched && !isValid
                                    }">
                        <input type="text" inputmode="numeric" pattern="[0-9]*" id="nim_nip" name="nim_nip" required placeholder="Masukkan NIM / NIP..."
                            class="w-full text-xs font-medium text-left bg-transparent p-2 smooth-corners-lg rounded-2xl  border-[1.5px] focus:outline-none focus:border-teal-500 focus:text-gray-500"
                            :class="{
                                    'text-gray-500': true,
                                    'text-red-500': touched && !isValid
                                    }"
                            x-model="nimNip"
                            @input="localStorage.setItem('nim_nip', nimNip)"
                            @blur="touched = true; isValid = nimNip != '' && /^\d*$/.test(nimNip)">
                    </div>

                    <div>
                        <span class="text-xs text-red-500"
                            x-show="touched && (nimNip === '' || !/^\d*$/.test(nimNip))"
                            x-transition>
                            <span x-show="nimNip === ''">Wajib diisi</span>
                            <span x-show="nimNip !== '' && !/^\d*$/.test(nimNip)">Hanya bisa diisi angka</span>
                        </span>
                    </div>
                </div>

                <div class="flex flex-col justify-start items-start w-[250px] relative gap-1"
                    x-data="{ tanggalLahir: localStorage.getItem('tanggal_lahir') || '', touched: false }">
                    <label for="tanggal_lahir" class="text-sm font-medium text-left text-black">Tanggal Lahir</label>
                    <div class="flex justify-start items-center self-stretch flex-grow-0 flex-shrink-0 relative overflow-hidden gap-2"
                        :class="{
                                    'border-gray-500': !touched,
                                    'border-red-500': touched && tanggalLahir === ''                          
                                    }">

                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" required
                            class="w-full text-xs font-medium text-left bg-transparent p-2 smooth-corners-lg rounded-2xl border-gray-500 text-gray-500  border-[1.5px] focus:outline-none focus:border-teal-500 focus:text-gray-500"
                            :class="{
                                        'text-red-500': touched && tanggalLahir === ''
                                        }"
                            x-model="tanggalLahir"
                            @input="localStorage.setItem('tanggal_lahir', tanggalLahir)"
                            @blur="touched = true">

                    </div>
                    <div>
                        <span class="text-xs text-red-500"
                            x-show="touched && tanggalLahir === ''"
                            x-transition>Wajib diisi</span>
                    </div>
                </div>

                 <div class="flex justify-end w-full px-6 mt-1"
                                        x-data="{ open: false }">
                                        <button type="button" class="text-teal-500 text-[14px] font-medium hover:text-teal-800 hover:underline"
                                            @click="open = !open"
                                            :aria-expanded="open"
                                            aria-haspopup="true">Bantuan?</button>
                                        <template x-teleport="body">
                                            <div class="absolute inset-0 z-10 opacity-0 invisible transition-all duration-300 flex items-center justify-center  bg-black/70 backdrop-blur-2xl"
                                                :class="open && 'opacity-100! visible!'">
                                                <div class="relative w-full max-w-4xl  h-120 rounded-xl bg-white overflow-hidden">

                                                    <div class="absolute h-full w-[45%]  bg-[url(/images/bantuan.webp)] bg-cover bg-center outline-3 outline-teal-700"></div>

                                                    <button type="button" class="absolute right-[3%] top-[4%] h-8 w-8 flex items-center justify-center z-999"
                                                        @click="open = !open"> <i class="ph ph-plus text-4xl text-teal-700 rotate-45"></i></button>

                                                    <div class="absolute text-slate-900 left-1/2">
                                                        <div class="py-10">
                                                            <h1 class="text-5xl font-bold tracking-tight max-w-[50%] text-teal-700">Bantuan</h1>
                                                            <h1 class="text-7xl font-bold tracking-tight max-w-[50%] text-teal-700">Poliklinik</h1>
                                                        </div>
                                                        <div class="flex flex-col gap-2 text-base max-w-[87%] text-justify">
                                                            <p>1. Pastikan NIM/NIP aktif di sistem civitas akademika dan isi tanggal lahir serta keluhan sesuai kondisi saat ini.</p>
                                                            <p>2. Pastikan mengisi form sesuai dengan ketentuan berobat</p>
                                                            <p>3. Hubungi call center / admin poliklinik jika NIM/NIP tidak terdaftar atau form gagal dikirim dengan klik tautan di <a href="/kontak" class="text-teal-500 hover:text-teal-700 hover:underline">sini</a>.</p>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                <div class="flex flex-col items-center gap-2 mt-6 w-full">
                    <button type="submit" class="w-[188px] h-[52px] smooth-corners-md rounded-3xl bg-teal-500 flex flex-row gap-2 items-center justify-center hover:bg-teal-600 transition-colors shadow-md">
                        <p class="text-base font-semibold text-white">Cari</p>
                        <i class="ph ph-magnifying-glass text-white text-[18px]"></i>
                    </button>

                    <a href="/" class="text-sm font-medium mt-2 text-slate-500 hover:text-teal-600 hover:underline"
                        onclick="localStorage.clear();">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>