<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q4: Abstraction

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';

    if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
        throw new RuntimeException("Failed to create output directory: {$dir}");
    }

    $filePath = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}

$rows = [
    ['StudentID' => '22458959', 'Name' => 'Kweku Boateng', 'Course' => 'DCIT 201', 'Score' => 88],
    ['StudentID' => '22459012', 'Name' => 'Ama Mensah', 'Course' => 'DCIT 203', 'Score' => 92],
    ['StudentID' => '22459104', 'Name' => 'Kojo Osei', 'Course' => 'DCIT 207', 'Score' => 76],
];

$date = '2026-12-29';
$csvExporter = new CsvExporter('Student Scores Report', $date);
$mdExporter = new MarkdownExporter('Student Scores Report', $date);

echo '--- CSV Export ---' . PHP_EOL;
echo $csvExporter->export($rows) . PHP_EOL;
$csvPath = saveReport($csvExporter, $rows, 'student-scores');
echo 'Saved to: ' . $csvPath . PHP_EOL;

echo PHP_EOL . '--- Markdown Export ---' . PHP_EOL;
echo $mdExporter->export($rows) . PHP_EOL;
$mdPath = saveReport($mdExporter, $rows, 'student-scores');
echo 'Saved to: ' . $mdPath . PHP_EOL;

echo PHP_EOL;
try {
    new ReportExporter('Invalid Report', $date);
} catch (Error $e) {
    echo 'Instantiation error: ' . $e->getMessage() . PHP_EOL;
}
