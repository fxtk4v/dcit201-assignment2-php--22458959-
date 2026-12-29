<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->toCsvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toCsvLine(array_values($row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    private function toCsvLine(array $values): string
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $values, ',', '"', '');
        rewind($handle);
        $line = stream_get_contents($handle);
        fclose($handle);

        return rtrim($line, "\r\n");
    }
}
