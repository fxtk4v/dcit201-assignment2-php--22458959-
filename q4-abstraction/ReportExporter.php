<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q4: Abstraction

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date,
    ) {}

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return sprintf('Records: %d | %s', $count, $this->stamp($this->date));
    }

    final public function export(array $rows): string
    {
        $lines = [];

        if ($rows !== []) {
            $firstRow = reset($rows);
            $lines[] = $this->formatHeader(array_keys($firstRow));

            foreach ($rows as $row) {
                $lines[] = $this->formatRow($row);
            }
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines);
    }
}
