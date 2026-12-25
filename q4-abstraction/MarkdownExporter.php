<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 4: Abstraction, MarkdownExporter

require_once __DIR__ . "/ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "md";
    }

    // Title, column names, then the line Markdown needs under the column names
    protected function formatHeader(array $columns): string
    {
        $line = array_fill(0, count($columns), "---");
        return "# " . $this->title . "\n\n"
            . $this->formatRow($columns)
            . $this->formatRow($line);
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |\n";
    }

    // The empty line stops the footer from joining the table
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}
