<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $escaped = array_map([$this, 'escapeCell'], $columns);
        $separator = array_fill(0, count($escaped), '---');

        return implode(PHP_EOL, [
            '# ' . $this->title,
            '',
            '| ' . implode(' | ', $escaped) . ' |',
            '| ' . implode(' | ', $separator) . ' |',
        ]);
    }

    protected function formatRow(array $row): string
    {
        $escaped = array_map([$this, 'escapeCell'], array_values($row));

        return '| ' . implode(' | ', $escaped) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }

    private function escapeCell(mixed $value): string
    {
        return str_replace('|', '\\|', (string) $value);
    }
}
