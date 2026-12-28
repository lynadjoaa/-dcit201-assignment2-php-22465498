<?php
declare(strict_types=1);

// Name: Marilyn Dziedzorm Ayitey
// Student ID: 22465498
// Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns) . PHP_EOL;
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_values($row)) . PHP_EOL;
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . "Total records: " . $count . PHP_EOL .
            $this->stamp($this->date) . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
