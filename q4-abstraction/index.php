<?php

declare(strict_types=1);
// Name: Adu-Boahen Samuel
//  Student ID: 22483254 
//  Question 4


require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama Mensah', 'Lab1' => 18, 'Lab2' => 19],
    ['Student' => 'Kojo Boateng', 'Lab1' => 15, 'Lab2' => 17],
    ['Student' => 'Esi Owusu', 'Lab1' => 20, 'Lab2' => 19],
];

$title = 'Lab Scores Report';
$date = '2026-12-28';

$csv = new CsvExporter($title, $date);
$md = new MarkdownExporter($title, $date);

echo "=== CSV EXPORT ===" . PHP_EOL;
echo $csv->export($rows) . PHP_EOL;
$csvPath = saveReport($csv, $rows, 'lab-scores');
echo "Saved to: {$csvPath}" . PHP_EOL . PHP_EOL;

echo "=== MARKDOWN EXPORT ===" . PHP_EOL;
echo $md->export($rows) . PHP_EOL;
$mdPath = saveReport($md, $rows, 'lab-scores');
echo "Saved to: {$mdPath}" . PHP_EOL . PHP_EOL;

try {
    /** @phpstan-ignore-next-line */
    $exporter = new ReportExporter($title, $date);
} catch (Throwable $e) {
    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . PHP_EOL;
}