<?php

/**
 * Standalone PDF template for the monthly recap.
 *
 * Laid out for dompdf, which ignores flex and grid: every column is a table
 * cell and every measurement is in points. Geometry follows the format the
 * team approved, so the numbers below are not free choices.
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

$weeks = [];
$weeksSource = $snapshot['weeks'] ?? null;

if (is_array($weeksSource)) {
    foreach ($weeksSource as $week) {
        if (!is_array($week)) {
            continue;
        }

        $weeks[] = [
            'week' => (int) ($week['week'] ?? 0),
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

$totals = $snapshot['totals'] ?? null;
$totals = is_array($totals) ? $totals : [];
$totalAll = (int) ($totals['total'] ?? 0);

$countFor = static function (array $row, string $slug): int {
    return 'umum' === $slug
        ? $row['umum']
        : ('gigi' === $slug ? $row['gigi'] : $row['konseling']);
};

/** A dash reads as "no visits"; a formatted zero would read as a measured value. */
$format = static fn (int $value): string => 0 === $value ? '-' : number_format($value, 0, ',', '.');

$periodLabel = '' === $periodStart
    ? '-'
    : report_date_label($periodStart).' sampai '.report_date_label($periodEnd);

$columnWidths = count($columns) > 1 ? [42.82, 15.07, 14.97, 15.09, 12.05] : [54.9, 22.55, 22.55];
$span = count($columns) + 2;

$logoPath = app_path('public/images/polinema-logo.png');
$fontDir = app_path('public/fonts');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Rekap Kunjungan Bulanan</title>
    <style>
        /*
         * Carlito is metric-compatible with Calibri, the font the approved
         * format was written in. dompdf takes a single family per rule: a
         * comma list is read as one unknown name and falls back to DejaVu.
         */
        @font-face {
            font-family: Carlito;
            font-style: normal;
            font-weight: normal;
            src: url("<?php echo e($fontDir); ?>/Carlito-Regular.ttf") format("truetype");
        }
        @font-face {
            font-family: Carlito;
            font-style: normal;
            font-weight: bold;
            src: url("<?php echo e($fontDir); ?>/Carlito-Bold.ttf") format("truetype");
        }
        @font-face {
            font-family: Carlito;
            font-style: italic;
            font-weight: normal;
            src: url("<?php echo e($fontDir); ?>/Carlito-Italic.ttf") format("truetype");
        }

        @page { margin: 58pt 48.75pt 55pt 48.75pt; }

        body {
            margin: 0;
            padding-top: 3.6pt;
            font-family: Carlito;
            font-size: 9.375pt;
            line-height: 1.2;
            color: #000000;
        }

        table { border-collapse: collapse; width: 100%; }

        /* Letterhead: four lines on the left, the emblem on the right. */
        table.head td { padding: 0; vertical-align: top; }
        table.head td.brand { width: 61.5pt; text-align: right; }
        table.head td.brand img { width: 61.5pt; height: 61.5pt; }
        .line { font-size: 9.75pt; line-height: 1.15; }
        .line.strong { font-weight: bold; }

        .unit {
            margin: 24pt 0 3.1pt;
            text-align: right;
            font-size: 8.25pt;
            font-style: italic;
            line-height: 1;
        }

        /* Fixed layout takes its column widths from the first row's cells. */
        table.grid { border: 0.75pt solid #000000; border-collapse: collapse; table-layout: fixed; }
        table.grid th, table.grid td { border-left: 0.75pt solid #000000; }
        table.grid .first { border-left: 0; }

        table.grid thead th {
            height: 38pt;
            line-height: 12.55pt;
            padding: 0 4.5pt;
            background-color: #0a4a3a;
            color: #ffffff;
            font-size: 9.375pt;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
        }

        table.grid tr.scope > th {
            height: 0;
            line-height: 11.35pt;
            border-bottom: 0.75pt solid #000000;
            padding: 0 5pt;
            background-color: #d9d9d9;
            color: #000000;
            font-size: 9.375pt;
            font-weight: normal;
            text-align: left;
            vertical-align: middle;
        }

        table.grid tr.week > td { height: 26.03pt; line-height: 7.5pt; vertical-align: middle; }
        table.grid td.period { padding: 0 4.5pt; }
        table.grid td.period .no { padding-right: 18.5pt; }
        table.grid td.period .dates { padding-left: 28pt; }
        table.grid td.num { padding: 0 4.5pt; text-align: right; }
        table.grid .label { font-weight: bold; line-height: 7.5pt; }
        table.grid .span { font-size: 8.25pt; color: #545454; line-height: 7.5pt; }

        table.grid tr.gap > td {
            height: 11.25pt;
            padding: 0;
            font-size: 0;
            line-height: 0;
            border-top: 0.75pt solid #000000;
            border-bottom: 0.75pt solid #000000;
        }

        table.grid tr.total > td {
            height: 18.6pt;
            line-height: 12.55pt;
            padding: 0 4.5pt;
            font-weight: bold;
            vertical-align: middle;
            border-bottom: 0.75pt solid #000000;
        }

        table.grid tr.none > td {
            height: 19.3pt;
            line-height: 12.55pt;
            padding: 0 5pt;
            font-style: italic;
            vertical-align: middle;
        }
        table.grid tr.tail > td { height: 12pt; padding: 0; font-size: 0; line-height: 0; }

        .notes { margin-top: 12pt; font-size: 8.25pt; line-height: 9pt; }
        .notes .title { font-weight: bold; }
        .notes .item { padding-left: 31.9pt; text-indent: -16.2pt; }
        .notes .closing { padding-left: 33.7pt; }
    </style>
</head>
<body>
    <table class="head">
        <tr>
            <td>
                <div class="line strong">Poliklinik Politeknik Negeri Malang</div>
                <div class="line strong">LAPORAN REKAP KUNJUNGAN BULANAN</div>
                <div class="line">Periode: <?php echo e($periodLabel); ?></div>
                <div class="line">Poli: <?php echo e($serviceName); ?></div>
            </td>
            <td class="brand"><img src="<?php echo e($logoPath); ?>" alt=""></td>
        </tr>
    </table>

    <p class="unit">dalam jumlah kunjungan</p>

    <table class="grid">
        <thead>
            <tr>
                <th class="first" style="width:<?php echo e((string) $columnWidths[0]); ?>%">PERIODE</th>
                <?php $index = 1; ?>
                <?php foreach ($columns as $slug => $name) { ?>
                    <th style="width:<?php echo e((string) $columnWidths[$index]); ?>%"><?php echo str_replace('/', '/<br>', e(mb_strtoupper($name))); ?></th>
                    <?php ++$index; ?>
                <?php } ?>
                <th style="width:<?php echo e((string) $columnWidths[$index]); ?>%">TOTAL</th>
            </tr>
            <tr class="scope">
                <th class="first" colspan="<?php echo e((string) $span); ?>">RINCIAN KUNJUNGAN PER MINGGU</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($weeks as $week) { ?>
                <tr class="week">
                    <td class="period first"><span class="label no"><?php echo e((string) $week['week']); ?>.</span><span class="label"><?php echo e($week['label']); ?></span><br><span class="span dates"><?php echo e(report_date_label($week['start'])); ?> sampai <?php echo e(report_date_label($week['end'])); ?></span></td>
                    <?php foreach ($columns as $slug => $name) { ?>
                        <td class="num"><?php echo e($format($countFor($week, $slug))); ?></td>
                    <?php } ?>
                    <td class="num"><?php echo e($format($week['total'])); ?></td>
                </tr>
            <?php } ?>
            <tr class="gap">
                <td class="first" colspan="<?php echo e((string) $span); ?>">&nbsp;</td>
            </tr>
            <tr class="total">
                <td class="first">TOTAL KUNJUNGAN</td>
                <?php foreach ($columns as $slug => $name) { ?>
                    <td class="num"><?php echo e($format($countFor($totals, $slug))); ?></td>
                <?php } ?>
                <td class="num"><?php echo e($format($totalAll)); ?></td>
            </tr>
            <?php if (0 === $totalAll) { ?>
                <tr class="none">
                    <td class="first" colspan="<?php echo e((string) $span); ?>">Belum ada kunjungan pada periode ini.</td>
                </tr>
            <?php } else { ?>
                <tr class="tail">
                    <td class="first" colspan="<?php echo e((string) $span); ?>"></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="notes">
        <div class="title">Keterangan :</div>
        <div class="item">1) Angka dihitung dari kunjungan terdaftar per tanggal antrean, di luar kunjungan yang dibatalkan. Tanda "-" berarti tidak ada kunjungan.</div>
        <div class="item">2) Dicetak pada <?php echo e($generatedAt); ?> oleh <?php echo e($actorName); ?>.</div>
        <div class="closing">Dokumen dihasilkan otomatis oleh VALENIA.</div>
    </div>
</body>
</html>
