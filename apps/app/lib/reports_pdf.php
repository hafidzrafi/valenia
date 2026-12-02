<?php

declare(strict_types=1);

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Render the monthly recap PDF from a snapshot.
 *
 * The bytes are returned in memory and never written to disk. The log row
 * created by report_persist() is the durable record; the PDF is derived data.
 *
 * @param array<string, mixed> $snapshot
 */
function report_render_pdf(array $snapshot, string $generatedAt, string $actorName): string
{
    $html = render(app_path('app/views/reports/rekap-bulanan-pdf.php'), [
        'snapshot' => $snapshot,
        'generatedAt' => $generatedAt,
        'actorName' => $actorName,
    ]);

    $options = new Options();
    $options->setChroot(app_path());
    $options->setTempDir(report_pdf_temp_dir());
    $options->setIsRemoteEnabled(false);
    $options->setDefaultFont('DejaVu Sans');

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    report_pdf_draw_footer($dompdf, $generatedAt, $actorName);

    return $dompdf->output();
}

/**
 * Draw the recurring footer on every page.
 *
 * The footer is drawn on the canvas rather than laid out in HTML because only
 * page_text() substitutes {PAGE_NUM}/{PAGE_COUNT} per page. An end_document
 * callback cannot do this: it receives the page count, not the current page,
 * so every page would be stamped with the same number.
 */
function report_pdf_draw_footer(Dompdf $dompdf, string $generatedAt, string $actorName): void
{
    $canvas = $dompdf->getCanvas();
    $fontMetrics = $dompdf->getFontMetrics();
    $font = $fontMetrics->getFont('DejaVu Sans');
    $size = 7.5;
    $ink = [0.322, 0.412, 0.400];

    // A4 is 595.28pt wide; the 16mm side margin is 45.35pt.
    $left = 45.35;
    $right = $canvas->get_width() - 45.35;
    $ruleY = $canvas->get_height() - 41.89;
    $baseline = $ruleY + 12.0;

    $canvas->page_line($left, $ruleY, $right, $ruleY, [0.843, 0.898, 0.886], 0.7);
    $canvas->page_text($left, $baseline, 'Dicetak '.$generatedAt.' oleh '.$actorName, $font, $size, $ink);

    // Measure against the last page so the widest label keeps the right edge.
    $widest = 'Halaman '.$canvas->get_page_count().' / '.$canvas->get_page_count();
    $width = $fontMetrics->getTextWidth($widest, $font, $size);
    $canvas->page_text($right - $width, $baseline, 'Halaman {PAGE_NUM} / {PAGE_COUNT}', $font, $size, $ink);
}

/**
 * Writable scratch directory for dompdf font caching.
 *
 * The runtime image runs as a non-root user, so this stays under the system
 * temp directory instead of the application tree.
 */
function report_pdf_temp_dir(): string
{
    $dir = sys_get_temp_dir().'/valenia-dompdf';

    if (is_dir($dir)) {
        return $dir;
    }

    if (!mkdir($dir, 0o777, true) && !is_dir($dir)) {
        throw new RuntimeException('Direktori sementara PDF tidak dapat dibuat.');
    }

    return $dir;
}
