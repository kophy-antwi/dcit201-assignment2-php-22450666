<?php
// Name: Antwi Silas
// Student ID: 22450666
// Question 4

declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    // Blank lines keep the footer out of the table and on two lines
    protected function formatFooter(int $count): string
    {
        return "\nRecords: $count\n\n" . $this->stamp($this->date);
    }
}