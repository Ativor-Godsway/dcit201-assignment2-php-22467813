<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 4: Abstraction, abstract class

require_once __DIR__ . "/Exportable.php";
require_once __DIR__ . "/Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    // Each exporter must write its own version of these
    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . ", " . $this->stamp($this->date) . "\n";
    }

    // final: header, rows and footer always come in this order
    final public function export(array $rows): string
    {
        if (count($rows) === 0) {
            throw new InvalidArgumentException("There are no rows to export");
        }
        // the keys of the first row are the column names
        $output = $this->formatHeader(array_keys($rows[0]));
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        $output .= $this->formatFooter(count($rows));
        return $output;
    }
}
