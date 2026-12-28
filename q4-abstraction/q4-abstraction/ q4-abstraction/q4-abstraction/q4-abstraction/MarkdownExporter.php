<?php
declare(strict_types=1);

// Name: Marilyn Dziedzorm Ayitey
// Student ID: 22465498
// Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . PHP_EOL . PHP_EOL;

        $header .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;

        $header .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |" . PHP_EOL;

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |" . PHP_EOL;
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . "**Total records:** " . $count . PHP_EOL .
            $this->stamp($this->date) . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
