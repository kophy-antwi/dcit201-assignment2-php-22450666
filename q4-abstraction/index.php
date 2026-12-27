<?php
// Name: Antwi Silas
// Student ID: 22450666
// Question 4

declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    ['Name' => 'Ama Mensah', 'Lab 1' => 18, 'Lab 2' => 17],
    ['Name' => 'Kofi Boateng', 'Lab 1' => 15, 'Lab 2' => 19],
    ['Name' => 'Esi Owusu', 'Lab 1' => 20, 'Lab 2' => 16],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', $date),
    new MarkdownExporter('DCIT 201 Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo "--- {$exporter->getFileExtension()} export ---\n";
    echo $exporter->export($rows);

    $path = saveReport($exporter, $rows, 'lab-scores');
    echo "Saved to: $path\n\n";
}

echo "--- Abstract class check ---\n";
try {
    new ReportExporter('Test', $date);
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}
