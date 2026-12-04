<?php
/**
 * Navigasi halaman (pagination) yang dipakai ulang di halaman admin.
 * Tampilan: satu kapsul berisi panah kiri, 3 nomor halaman, dan panah kanan.
 *
 * @var int    $halaman        halaman aktif
 * @var int    $jumlahHalaman  jumlah seluruh halaman
 * @var int    $total          jumlah seluruh baris
 * @var int    $perHalaman     baris per halaman
 * @var string $urlDasar       alamat halaman tanpa query, contoh '/admin/profil/aktivitas'
 * @var string $satuan         kata benda di teks ringkasan, contoh 'aktivitas'
 */
$tautan = static fn (int $n): string => $urlDasar.'?page='.$n;
$jumlahHalaman = max(1, $jumlahHalaman);
$total = max(0, $total);
$perHalaman = max(1, $perHalaman);
$halamanAktif = max(1, $halaman);

$mulai = 0 === $total ? 0 : ($halamanAktif - 1) * $perHalaman + 1;
$selesai = min($total, $halamanAktif * $perHalaman);

// Tampilkan maksimal 3 nomor halaman, bergeser mengikuti halaman aktif.
$awal = max(1, min($halamanAktif - 1, $jumlahHalaman - 2));
$akhir = min($jumlahHalaman, $awal + 2);
?>
<nav class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-4" aria-label="Navigasi halaman">
    <p class="text-xs text-slate-500">Menampilkan <?php echo $mulai; ?>–<?php echo $selesai; ?> dari <?php echo $total; ?> <?php echo e($satuan); ?></p>

    <?php if (1 < $jumlahHalaman) { ?>
        <ul class="flex items-center gap-1 rounded-full border border-slate-300 bg-white px-2 py-1">
            <li>
                <?php if (1 < $halamanAktif) { ?>
                    <a href="<?php echo e($tautan($halamanAktif - 1)); ?>" aria-label="Halaman sebelumnya"
                        class="flex size-9 items-center justify-center rounded-full text-slate-700 transition-colors hover:bg-slate-100">
                        <i class="ph ph-caret-left"></i>
                    </a>
                <?php } else { ?>
                    <span aria-hidden="true" class="flex size-9 items-center justify-center text-slate-300">
                        <i class="ph ph-caret-left"></i>
                    </span>
                <?php } ?>
            </li>

            <?php if (1 < $awal) { ?>
                <li aria-hidden="true" class="flex size-9 items-center justify-center text-xs text-slate-400">…</li>
            <?php } ?>

            <?php for ($n = $awal; $n <= $akhir; ++$n) { ?>
                <li>
                    <a href="<?php echo e($tautan($n)); ?>" aria-label="Halaman <?php echo $n; ?>"
                        <?php echo $n === $halamanAktif ? 'aria-current="page"' : ''; ?>
                        class="relative flex size-9 items-center justify-center text-sm transition-colors <?php echo $n === $halamanAktif ? 'font-bold text-teal-700' : 'font-medium text-slate-700 hover:text-teal-700'; ?>">
                        <?php echo $n; ?>
                        <?php if ($n === $halamanAktif) { ?>
                            <span aria-hidden="true" class="absolute bottom-0 left-1/2 h-0.5 w-5 -translate-x-1/2 rounded-full bg-teal-600"></span>
                        <?php } ?>
                    </a>
                </li>
            <?php } ?>

            <?php if ($akhir < $jumlahHalaman) { ?>
                <li aria-hidden="true" class="flex size-9 items-center justify-center text-xs text-slate-400">…</li>
            <?php } ?>

            <li>
                <?php if ($halamanAktif < $jumlahHalaman) { ?>
                    <a href="<?php echo e($tautan($halamanAktif + 1)); ?>" aria-label="Halaman berikutnya"
                        class="flex size-9 items-center justify-center rounded-full text-slate-700 transition-colors hover:bg-slate-100">
                        <i class="ph ph-caret-right"></i>
                    </a>
                <?php } else { ?>
                    <span aria-hidden="true" class="flex size-9 items-center justify-center text-slate-300">
                        <i class="ph ph-caret-right"></i>
                    </span>
                <?php } ?>
            </li>
        </ul>
    <?php } ?>
</nav>