<?php

/** @var array{rows: list<array<string, mixed>>, total: int, page: int, pages: int, per_page: int} $history */
/** @var null|array<string, mixed> $detail */
/** @var string $search */
/** @var string $serviceId */
/** @var string $status */
/** @var list<array<string, mixed>> $services */
/** @var null|string $flash */
$active = 'riwayat';
$role = $role ?? 'admin';
$headerTitle = 'Riwayat Kunjungan';
$adminNama = 'Petugas '.ucfirst($role);
$adminUnit = 'Poliklinik Polinema';

$statusClass = [
    'menunggu' => 'bg-slate-200 text-slate-700',
    'dilayani' => 'bg-amber-100 text-amber-800',
    'selesai' => 'bg-emerald-100 text-emerald-800',
    'batal' => 'bg-rose-100 text-rose-700',
    'expired' => 'bg-slate-300 text-slate-700',
];

$statusLabel = [
    'menunggu' => 'Menunggu',
    'dilayani' => 'Dilayani',
    'selesai' => 'Selesai',
    'batal' => 'Dibatalkan',
    'expired' => 'Kedaluwarsa',
];

$filters = array_filter(
    ['q' => $search, 'poli' => $serviceId, 'status' => $status],
    static fn (string $value): bool => '' !== $value,
);

// Read by the detail modal, which only renders when $detail is set.
$detailStatus = null !== $detail ? (string) $detail['status'] : '';
$detailDate = null !== $detail
    ? (new DateTimeImmutable((string) $detail['queue_date']))->format('d/m/Y')
    : '';

/** Build a link that keeps the active filters and replaces the given keys. */
$linkTo = static function (array $override) use ($filters): string {
    $params = array_filter(
        array_merge($filters, $override),
        static fn (string $value): bool => '' !== $value,
    );

    return '/admin/riwayat'.([] === $params ? '' : '?'.http_build_query($params));
};

$fieldClass = 'h-11 rounded-full border border-white/70 bg-white/80 px-4 text-[13px] text-slate-800 focus:border-teal-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600';

$page = (int) $history['page'];
$perPage = (int) $history['per_page'];
$total = (int) $history['total'];
$pages = (int) $history['pages'];
$firstRow = 0 === $total ? 0 : ($page - 1) * $perPage + 1;
$lastRow = min($total, $page * $perPage);

// Visits grow without bound: the seeded set is already thousands of pages, so
// the pager renders a window around the current page instead of every number.
$windowStart = max(1, $page - 2);
$windowEnd = min($pages, $page + 2);
?>
<div class="flex min-h-screen flex-col lg:flex-row">
    <?php include __DIR__.'/../components/admin-sidebar.php'; ?>

    <div class="flex min-h-screen min-w-0 flex-1 flex-col"
         style="background: radial-gradient(circle at 85% 15%, rgba(160,215,205,0.7) 0%, transparent 50%), linear-gradient(135deg, #a9dcb0 0%, #88cebb 50%, #3fa896 100%);">

        <div class="mx-auto flex w-full max-w-[1080px] flex-1 flex-col px-8 pb-10">
            <?php include __DIR__.'/../components/admin-header.php'; ?>

            <main class="mt-[21px] flex flex-col gap-6">
                <?php if (null !== ($flash ?? null) && '' !== $flash) { ?>
                    <p class="rounded-2xl bg-white/80 px-4 py-2 text-sm text-teal-800"><?php echo e($flash); ?></p>
                <?php } ?>

                <?php /* htmx swaps only the results, so the caret never leaves the search box. The plain GET still works without JS. */ ?>
                <form method="GET" action="/admin/riwayat" role="search"
                      class="flex min-w-0 flex-col gap-3 sm:flex-row sm:items-center"
                      hx-get="/admin/riwayat"
                      hx-trigger="submit"
                      hx-target="#riwayat-hasil"
                      hx-select="#riwayat-hasil"
                      hx-swap="outerHTML"
                      hx-indicator="#riwayat-hasil"
                      hx-push-url="true">
                    <div class="relative min-w-0 flex-1">
                        <i class="ph ph-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[16px] text-slate-500" aria-hidden="true"></i>
                        <input type="search" name="q" value="<?php echo e($search); ?>"
                               placeholder="Cari nama, NIM, atau NIP" aria-label="Cari kunjungan"
                               autocomplete="off"
                               hx-get="/admin/riwayat"
                               hx-trigger="input changed delay:350ms"
                               class="h-11 w-full rounded-full border border-white/70 bg-white/80 pl-11 pr-4 text-[13px] text-slate-800 placeholder:text-slate-600 focus:border-teal-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                    </div>

                    <?php /* hx-include keeps the search term when only a filter changes. */ ?>
                    <select name="poli" aria-label="Saring menurut poli"
                            hx-get="/admin/riwayat" hx-trigger="change" hx-include="closest form"
                            class="<?php echo $fieldClass; ?>">
                        <option value="">Semua poli</option>
                        <?php foreach ($services as $service) { ?>
                            <option value="<?php echo e((string) $service['id']); ?>"
                                <?php echo (string) $service['id'] === $serviceId ? 'selected' : ''; ?>>
                                <?php echo e((string) $service['name']); ?>
                            </option>
                        <?php } ?>
                    </select>

                    <select name="status" aria-label="Saring menurut status"
                            hx-get="/admin/riwayat" hx-trigger="change" hx-include="closest form"
                            class="<?php echo $fieldClass; ?>">
                        <option value="">Semua status</option>
                        <?php foreach ($statusLabel as $key => $label) { ?>
                            <option value="<?php echo e($key); ?>" <?php echo $key === $status ? 'selected' : ''; ?>>
                                <?php echo e($label); ?>
                            </option>
                        <?php } ?>
                    </select>

                    <button type="submit"
                            class="h-11 shrink-0 rounded-full bg-teal-700 px-6 text-[13px] font-semibold text-white transition-colors hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                        Cari
                    </button>

                    <?php if ([] !== $filters) { ?>
                        <a href="/admin/riwayat"
                           class="inline-flex h-11 shrink-0 items-center rounded-full border border-white/70 bg-white/80 px-5 text-[13px] font-medium text-slate-700 transition-colors hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                            Reset
                        </a>
                    <?php } ?>
                </form>

                <div id="riwayat-hasil" class="flex flex-col gap-6 transition-opacity [&.htmx-request]:opacity-60">
                    <?php /* Same overlay as the other admin pages: the page behind it dims and the
                           detail sits centred. htmx swaps only this container so the table and the
                           scroll position survive; the plain href still opens it without JS. */ ?>
                    <div id="riwayat-modal">
                        <?php if (null !== $detail) { ?>
                            <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/40 p-4"
                                 hx-get="<?php echo e($linkTo(['detail' => ''])); ?>"
                                 hx-target="#riwayat-modal" hx-select="#riwayat-modal" hx-swap="outerHTML"
                                 hx-push-url="true"
                                 hx-trigger="click[event.target===this], keyup[key=='Escape'] from:body"
                                 role="dialog" aria-modal="true" aria-label="Detail kunjungan">
                                <div class="my-auto w-full max-w-[620px]">
                                    <section class="w-full rounded-[36px] border-2 border-white/60 bg-white px-6 py-6 font-sans shadow-[0_5px_18px_rgba(40,120,105,0.18)] sm:rounded-[60px] sm:px-8 sm:py-7">
                                        <?php /* Written out here rather than including the shared patient
                                               partial: that partial is the whole card on /admin/periksa and
                                               /admin/kunjungan, so changing it would move those pages too. */ ?>
                                        <div class="mb-5 flex items-center justify-between gap-4">
                                            <h2 class="font-display text-[28px] font-semibold leading-[34px] text-slate-900">Data Pasien</h2>
                                            <span class="shrink-0 rounded-full px-4 py-1 text-xs font-semibold <?php echo $statusClass[$detailStatus] ?? $statusClass['menunggu']; ?>">
                                                <?php echo e($statusLabel[$detailStatus] ?? $detailStatus); ?>
                                            </span>
                                        </div>

                                        <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-[13px]">
                                            <div>
                                                <dt class="text-xs text-slate-600">Tanggal</dt>
                                                <dd class="font-semibold text-slate-900"><?php echo e($detailDate); ?></dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs text-slate-600">No. antrian</dt>
                                                <dd class="font-semibold text-slate-900"><?php echo e((string) ($detail['queue_code'] ?? '')); ?></dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs text-slate-600">Nama</dt>
                                                <dd class="font-semibold text-slate-900"><?php echo e((string) $detail['full_name']); ?></dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs text-slate-600">NIM/NIP</dt>
                                                <dd class="font-semibold text-slate-900"><?php echo e((string) $detail['identity_number']); ?></dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs text-slate-600">Poli</dt>
                                                <dd class="font-semibold text-slate-900"><?php echo e((string) $detail['service_name']); ?></dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs text-slate-600">Keluhan</dt>
                                                <dd class="font-semibold text-slate-900"><?php echo e((string) ($detail['complaint'] ?? '-')); ?></dd>
                                            </div>
                                        </dl>

                                        <div class="mt-6 border-t border-teal-900/10 pt-6">
                                            <h3 class="font-display text-[15px] font-semibold text-slate-900">Hasil Pemeriksaan</h3>

                                            <div class="mt-4 flex flex-col gap-4 text-[13px]">
                                                <div>
                                                    <p class="text-xs text-slate-600">Diagnosis / hasil pemeriksaan</p>
                                                    <p class="mt-1 font-medium leading-relaxed text-slate-900"><?php echo e('' !== (string) ($detail['diagnosis'] ?? '') ? (string) $detail['diagnosis'] : '-'); ?></p>
                                                </div>
                                                <div>
                                                    <p class="text-xs text-slate-600">Tindakan / penanganan</p>
                                                    <p class="mt-1 font-medium leading-relaxed text-slate-900"><?php echo e('' !== (string) ($detail['treatment'] ?? '') ? (string) $detail['treatment'] : '-'); ?></p>
                                                </div>
                                                <div>
                                                    <p class="text-xs text-slate-600">Catatan tambahan</p>
                                                    <p class="mt-1 font-medium leading-relaxed text-slate-900"><?php echo e('' !== (string) ($detail['note'] ?? '') ? (string) $detail['note'] : '-'); ?></p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-7 flex justify-end">
                                            <a href="<?php echo e($linkTo(['detail' => ''])); ?>"
                                               hx-get="<?php echo e($linkTo(['detail' => ''])); ?>"
                                               hx-target="#riwayat-modal" hx-select="#riwayat-modal" hx-swap="outerHTML"
                                               hx-push-url="true"
                                               class="inline-flex h-10 items-center justify-center rounded-full border border-teal-700 px-6 text-[13px] font-semibold text-teal-800 transition-colors hover:bg-teal-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
                                                Tutup
                                            </a>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        <?php } ?>
                    </div>

                    <section class="rounded-[40px] border-2 border-white/60 bg-white/90 p-6 font-sans shadow-[0_5px_18px_rgba(40,120,105,0.18)] backdrop-blur-md">
                        <h2 class="mb-5 font-display text-[28px] font-semibold leading-[34px] text-[#379a89]">Daftar Kunjungan</h2>

                        <?php if ([] === $history['rows']) { ?>
                            <p class="py-8 text-center text-[13px] text-slate-600">Tidak ada kunjungan yang cocok dengan pencarian.</p>
                        <?php } else { ?>
                            <div class="overflow-x-auto">
                                <table class="w-full table-fixed text-left text-[12px]">
                                    <colgroup>
                                        <col class="w-[11%]">
                                        <col class="w-[7%]">
                                        <col class="w-[16%]">
                                        <col class="w-[15%]">
                                        <col class="w-[11%]">
                                        <col class="w-[13%]">
                                        <col class="w-[15%]">
                                        <col class="w-[12%]">
                                    </colgroup>
                                    <thead>
                                        <tr class="border-b border-teal-900/15 text-[11px] uppercase tracking-[0.06em] text-slate-600">
                                            <th class="pb-3 font-semibold">Tanggal</th>
                                            <th class="pb-3 font-semibold">No</th>
                                            <th class="pb-3 font-semibold">Nama</th>
                                            <th class="pb-3 font-semibold">NIM/NIP</th>
                                            <th class="pb-3 font-semibold">Poli</th>
                                            <th class="pb-3 font-semibold">Keluhan</th>
                                            <th class="pb-3 text-center font-semibold">Status</th>
                                            <th class="pb-3 text-right font-semibold">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($history['rows'] as $row) { ?>
                                            <?php
                                $rowStatus = (string) $row['status'];
                                            $rowDate = new DateTimeImmutable((string) $row['queue_date']);
                                            ?>
                                            <tr class="border-t border-white/70 transition-colors hover:bg-teal-50/40">
                                                <td class="py-3 whitespace-nowrap tabular-nums text-slate-700"><?php echo e($rowDate->format('d/m/Y')); ?></td>
                                                <td class="py-3 font-semibold whitespace-nowrap tabular-nums text-slate-700"><?php echo e((string) ($row['queue_code'] ?? '')); ?></td>
                                                <td class="truncate py-3 pr-2 font-semibold text-slate-800"><?php echo e((string) $row['full_name']); ?></td>
                                                <td class="truncate py-3 pr-2 tabular-nums text-slate-700"><?php echo e((string) $row['identity_number']); ?></td>
                                                <td class="truncate py-3 pr-2 text-slate-700"><?php echo e((string) $row['service_name']); ?></td>
                                                <td class="py-3 pr-3 text-slate-700">
                                                    <span class="block max-w-[190px] truncate" title="<?php echo e((string) ($row['complaint'] ?? '')); ?>"><?php echo e((string) ($row['complaint'] ?? '-')); ?></span>
                                                </td>
                                                <td class="py-3 text-center">
                                                    <span class="rounded-full px-3 py-[3px] text-[11px] font-semibold <?php echo $statusClass[$rowStatus] ?? $statusClass['menunggu']; ?>">
                                                        <?php echo e($statusLabel[$rowStatus] ?? $rowStatus); ?>
                                                    </span>
                                                </td>
                                                <td class="py-3">
                                                    <div class="flex justify-end">
                                                        <a href="<?php echo e($linkTo(['detail' => (string) $row['id'], 'halaman' => (string) $page])); ?>"
                                                           hx-get="<?php echo e($linkTo(['detail' => (string) $row['id'], 'halaman' => (string) $page])); ?>"
                                                           hx-target="#riwayat-modal" hx-select="#riwayat-modal" hx-swap="outerHTML"
                                                           hx-push-url="true"
                                                           class="rounded-full border border-teal-700 px-3 py-1 text-[11px] font-semibold text-teal-800 transition-colors hover:bg-teal-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600"
                                                           aria-label="Buka detail kunjungan <?php echo e((string) ($row['queue_code'] ?? '')); ?>">
                                                            Detail
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                                <p>Menampilkan <?php echo $firstRow; ?>-<?php echo $lastRow; ?> dari <?php echo $total; ?> kunjungan</p>

                                <?php if ($pages > 1) { ?>
                                    <nav class="flex items-center gap-1" aria-label="Halaman riwayat">
                                        <a href="<?php echo e($linkTo(['halaman' => (string) max(1, $page - 1)])); ?>"
                                           class="grid size-7 place-items-center rounded-full text-slate-500 hover:bg-white <?php echo $page <= 1 ? 'pointer-events-none opacity-40' : ''; ?>"
                                           aria-label="Halaman sebelumnya">
                                            <i class="ph ph-caret-left text-[12px]" aria-hidden="true"></i>
                                        </a>

                                        <?php if ($windowStart > 1) { ?>
                                            <a href="<?php echo e($linkTo(['halaman' => '1'])); ?>"
                                               class="grid size-7 place-items-center rounded-full font-semibold text-slate-600 transition-colors hover:bg-white">1</a>
                                            <?php if ($windowStart > 2) { ?>
                                                <span class="grid size-7 place-items-center text-slate-500" aria-hidden="true">&hellip;</span>
                                            <?php } ?>
                                        <?php } ?>

                                        <?php for ($number = $windowStart; $number <= $windowEnd; ++$number) { ?>
                                            <a href="<?php echo e($linkTo(['halaman' => (string) $number])); ?>"
                                               class="grid size-7 place-items-center rounded-full font-semibold transition-colors <?php echo $number === $page ? 'bg-teal-700 text-white' : 'text-slate-600 hover:bg-white'; ?>"
                                               <?php echo $number === $page ? 'aria-current="page"' : ''; ?>><?php echo $number; ?></a>
                                        <?php } ?>

                                        <?php if ($windowEnd < $pages) { ?>
                                            <?php if ($windowEnd < $pages - 1) { ?>
                                                <span class="grid size-7 place-items-center text-slate-500" aria-hidden="true">&hellip;</span>
                                            <?php } ?>
                                            <a href="<?php echo e($linkTo(['halaman' => (string) $pages])); ?>"
                                               class="grid size-7 place-items-center rounded-full font-semibold text-slate-600 transition-colors hover:bg-white"><?php echo $pages; ?></a>
                                        <?php } ?>

                                        <a href="<?php echo e($linkTo(['halaman' => (string) min($pages, $page + 1)])); ?>"
                                           class="grid size-7 place-items-center rounded-full text-slate-500 hover:bg-white <?php echo $page >= $pages ? 'pointer-events-none opacity-40' : ''; ?>"
                                           aria-label="Halaman berikutnya">
                                            <i class="ph ph-caret-right text-[12px]" aria-hidden="true"></i>
                                        </a>
                                    </nav>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </section>
                </div>
            </main>
        </div>

        <?php include __DIR__.'/../components/admin-footer.php'; ?>
    </div>
</div>