<?php
declare(strict_types=1);

// Name: Marilyn Dziedzorm Ayitey
// Student ID: 22465498
// Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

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

    abstract protected function formatFooter(int $count): string;

    final public function export(array $rows): string
    {
        $columns = !empty($rows) ? array_keys($rows[0]) : [];

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}
