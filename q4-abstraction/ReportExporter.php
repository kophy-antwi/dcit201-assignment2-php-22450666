<?php
// Name: Antwi Silas
// Student ID: 22450666
// Question 4

declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count\n" . $this->stamp($this->date);
    }

    // The steps are fixed; subclasses only change the formatting
    final public function export(array $rows): string
    {
        $lines = [];

        // With no rows there are no keys to build a header from
        if ($rows !== []) {
            $lines[] = $this->formatHeader(array_keys($rows[array_key_first($rows)]));
        }

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}
