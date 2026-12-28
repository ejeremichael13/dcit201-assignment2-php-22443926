<?php
// Name: Michael Onyekachi Ejere | ID: 22443926 | Question 4
declare(strict_types=1);

require_once 'Exporters.php';

$rows = [
    ['ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '10000003', 'Name' => 'Esi Owusu', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', date('Y-m-d')),
    new MarkdownExporter('Lab Scores', date('Y-m-d')),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', date('Y-m-d'));
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
