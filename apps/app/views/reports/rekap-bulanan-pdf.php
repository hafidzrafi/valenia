<?php

/**
 * Standalone PDF template for the monthly recap.
 *
 * Rendered by dompdf, so there is no Tailwind and no shared layout. dompdf
 * ignores flex and grid, so every column here is a table cell. Every value is
 * escaped and every number is cast to int before output.
 *
 * @var array<string, mixed> $snapshot
 * @var string               $generatedAt
 * @var string               $actorName
 */
$period = $snapshot['period'] ?? null;
$periodStart = is_array($period) && isset($period['start']) && is_string($period['start']) ? $period['start'] : '';
$periodEnd = is_array($period) && isset($period['end']) && is_string($period['end']) ? $period['end'] : '';

$service = $snapshot['service'] ?? null;
$serviceSlug = is_array($service) && isset($service['slug']) && is_string($service['slug']) ? $service['slug'] : null;
$serviceName = is_array($service) && isset($service['name']) && is_string($service['name'])
    ? $service['name']
    : 'Semua Poli';
$columns = null !== $serviceSlug && isset(REPORT_SERVICES[$serviceSlug])
    ? [$serviceSlug => REPORT_SERVICES[$serviceSlug]]
    : REPORT_SERVICES;

/*
 * The summary strip has room for the full poli name; the table columns do not,
 * and "Konseling/Psikologi" would push the numbers out of alignment.
 */
$shortLabels = ['umum' => 'Umum', 'gigi' => 'Gigi', 'konseling' => 'Konseling'];

$weeksSource = $snapshot['weeks'] ?? null;
$weeks = [];

if (is_array($weeksSource)) {
    foreach ($weeksSource as $week) {
        if (!is_array($week)) {
            continue;
        }

        $weeks[] = [
            'label' => (string) ($week['label'] ?? ''),
            'start' => (string) ($week['start'] ?? ''),
            'end' => (string) ($week['end'] ?? ''),
            'umum' => (int) ($week['umum'] ?? 0),
            'gigi' => (int) ($week['gigi'] ?? 0),
            'konseling' => (int) ($week['konseling'] ?? 0),
            'total' => (int) ($week['total'] ?? 0),
        ];
    }
}

/*
 * Consecutive weeks without a single visit collapse into one row. A period that
 * ends mid-month otherwise spends its last rows on zeroes, and the reader has
 * to work out that the gap is a real result and not a missing page.
 */
$rows = [];
$gap = null;

foreach ($weeks as $week) {
    if (0 === $week['total']) {
        $gap = null === $gap
            ? ['first' => $week, 'last' => $week]
            : ['first' => $gap['first'], 'last' => $week];

        continue;
    }

    if (null !== $gap) {
        $rows[] = ['gap' => $gap];
        $gap = null;
    }

    $rows[] = ['gap' => null, 'week' => $week];
}

if (null !== $gap) {
    $rows[] = ['gap' => $gap];
}

$totalsSource = $snapshot['totals'] ?? null;
$totals = is_array($totalsSource) ? $totalsSource : [];

$totalAll = (int) ($totals['total'] ?? 0);

$summary = [['label' => 'Total kunjungan', 'count' => $totalAll]];

/*
 * A single-poli report has one column, and its count always equals the total.
 * Repeating the same number in two cards tells the reader nothing.
 */
if (count($columns) > 1) {
    foreach ($columns as $slug => $name) {
        $summary[] = [
            'label' => $name,
            'count' => 'umum' === $slug
                ? (int) ($totals['umum'] ?? 0)
                : ('gigi' === $slug ? (int) ($totals['gigi'] ?? 0) : (int) ($totals['konseling'] ?? 0)),
        ];
    }
}

$format = static fn (int $value): string => number_format($value, 0, ',', '.');

$periodLabel = '' === $periodStart
    ? '-'
    : report_date_label($periodStart).' – '.report_date_label($periodEnd);

$logoPath = app_path('public/images/valenia-logo.svg');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Kunjungan</title>
    <style>
        @page { margin: 15mm 16mm 20mm 16mm; }

        body {
            margin: 0;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9.5pt;
            line-height: 1.45;
            color: #10302c;
        }

        table { border-collapse: collapse; }

        /* Masthead */
        table.masthead { width: 100%; }
        table.masthead td { vertical-align: bottom; padding: 0; }
        table.masthead td.logo { width: 42pt; }
        table.masthead img { width: 34pt; }
        .wordmark {
            font-size: 15pt;
            font-weight: bold;
            letter-spacing: 0.16em;
            color: #2a9c8e;
        }
        .institution {
            text-align: right;
            font-size: 8pt;
            line-height: 1.4;
            color: #526966;
        }
        .rule { margin: 7pt 0 0; border-top: 1.4pt solid #2a9c8e; }

        h1 { margin: 22pt 0 0; font-size: 19pt; line-height: 1.2; letter-spacing: -0.01em; }
        .period { margin: 3pt 0 0; font-size: 10pt; color: #526966; }

        /* Summary strip: one frame, four cells, hairline dividers. */
        table.summary { width: 100%; margin: 20pt 0 0; border: 0.7pt solid #d7e5e2; background: #f1f7f5; }
        table.summary td { padding: 11pt 12pt; vertical-align: top; }
        table.summary td + td { border-left: 0.7pt solid #d7e5e2; }
        table.summary .count { font-size: 15pt; font-weight: bold; line-height: 1.1; }
        table.summary .label { margin: 2pt 0 0; font-size: 7.5pt; color: #526966; }

        /* Data table: horizontal hairlines only, so it reads as a report. */
        table.data { width: 100%; margin: 22pt 0 0; }
        table.data th {
            padding: 0 0 7pt;
            font-size: 7.5pt;
            font-weight: bold;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #526966;
            text-align: left;
            border-bottom: 1pt solid #10302c;
        }
        table.data th.num, table.data td.num { text-align: right; padding-left: 16pt; }
        table.data .period { text-align: left; padding-left: 0; }
        table.data td { padding: 10pt 0; border-bottom: 0.7pt solid #d7e5e2; vertical-align: top; }
        table.data td.week { font-weight: bold; }
        table.data .span { display: block; font-size: 7.5pt; font-weight: normal; color: #526966; }
        table.data tr.total td {
            padding-top: 11pt;
            border-bottom: 0;
            border-top: 1pt solid #10302c;
            font-weight: bold;
            font-size: 10pt;
        }
        table.data td.gap-label { color: #526966; }

        .note { margin: 18pt 0 0; font-size: 7.5pt; line-height: 1.5; color: #526966; }
    </style>
</head>
<body>
    <table class="masthead">
        <tr>
            <td class="logo"><img src="<?php echo e($logoPath); ?>" alt=""></td>
            <td><span class="wordmark">VALENIA</span></td>
            <td class="institution">
                Poliklinik Politeknik Negeri Malang<br>
                Laporan rekapitulasi kunjungan
            </td>
        </tr>
    </table>
    <div class="rule"></div>

    <h1>Laporan Rekap Kunjungan</h1>
    <p class="period"><?php echo e($periodLabel); ?> &middot; <?php echo e($serviceName); ?></p>

    <table class="summary">
        <tr>
            <?php foreach ($summary as $item) { ?>
                <td>
                    <div class="count"><?php echo e($format((int) $item['count'])); ?></div>
                    <p class="label"><?php echo e($item['label']); ?></p>
                </td>
            <?php } ?>
        </tr>
    </table>

    <table class="data">
        <colgroup>
            <col style="width:44%">
            <?php foreach ($columns as $slug => $name) { ?>
                <col style="width:<?php echo 56 / (count($columns) + 1); ?>%">
            <?php } ?>
            <col style="width:<?php echo 56 / (count($columns) + 1); ?>%">
        </colgroup>
        <thead>
            <tr>
                <th class="period">Periode</th>
                <?php foreach ($columns as $slug => $name) { ?>
                    <th class="num"><?php echo e($shortLabels[$slug] ?? $name); ?></th>
                <?php } ?>
                <th class="num">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row) { ?>
                <?php if (null !== $row['gap']) { ?>
                    <?php
                    $first = $row['gap']['first'];
                    $last = $row['gap']['last'];
                    $gapLabel = $first['label'] === $last['label']
                        ? $first['label']
                        : $first['label'].' – '.$last['label'];
                    ?>
                    <tr>
                        <td class="gap-label">
                            <?php echo e($gapLabel); ?> tanpa kunjungan
                            <span class="span">
                                <?php echo e(report_date_label($first['start'])); ?>
                                sampai
                                <?php echo e(report_date_label($last['end'])); ?>
                            </span>
                        </td>
                        <?php foreach ($columns as $slug => $name) { ?>
                            <td class="num gap-label">&ndash;</td>
                        <?php } ?>
                        <td class="num gap-label">&ndash;</td>
                    </tr>
                <?php } else { ?>
                    <?php $week = $row['week']; ?>
                    <tr>
                        <td class="week">
                            <?php echo e($week['label']); ?>
                            <span class="span">
                                <?php echo e(report_date_label($week['start'])); ?>
                                sampai
                                <?php echo e(report_date_label($week['end'])); ?>
                            </span>
                        </td>
                        <?php foreach ($columns as $slug => $name) { ?>
                            <?php
                            $count = 'umum' === $slug
                                ? $week['umum']
                                : ('gigi' === $slug ? $week['gigi'] : $week['konseling']);
                            ?>
                            <td class="num"><?php echo e($format($count)); ?></td>
                        <?php } ?>
                        <td class="num"><?php echo e($format($week['total'])); ?></td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr class="total">
                <td>Total</td>
                <?php foreach ($columns as $slug => $name) { ?>
                    <?php
                    $count = 'umum' === $slug
                        ? (int) ($totals['umum'] ?? 0)
                        : ('gigi' === $slug ? (int) ($totals['gigi'] ?? 0) : (int) ($totals['konseling'] ?? 0));
                    ?>
                    <td class="num"><?php echo e($format($count)); ?></td>
                <?php } ?>
                <td class="num"><?php echo e($format($totalAll)); ?></td>
            </tr>
        </tfoot>
    </table>

    <p class="note">
        Angka dihitung dari kunjungan terdaftar menurut tanggal antrean, di luar kunjungan yang
        dibatalkan atau kedaluwarsa. Dokumen ini dihasilkan otomatis oleh VALENIA.
    </p>

</body>
</html>
