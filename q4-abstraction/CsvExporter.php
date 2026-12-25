<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 4: Abstraction, CsvExporter

require_once __DIR__ . "/ReportExporter.php";

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "csv";
    }

    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row) . "\n";
    }
}
