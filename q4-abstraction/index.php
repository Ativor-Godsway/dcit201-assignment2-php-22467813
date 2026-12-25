<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 4: Abstraction, test program

require_once __DIR__ . "/CsvExporter.php";
require_once __DIR__ . "/MarkdownExporter.php";
require_once __DIR__ . "/saveReport.php";

$rows = [
    ["ID" => "10000001", "Name" => "Ama Mensah", "Score" => 82],
    ["ID" => "10000002", "Name" => "Kofi Boateng", "Score" => 67],
    ["ID" => "10000003", "Name" => "Efua Addo", "Score" => 74],
];

$csv = new CsvExporter("Lab 1 Scores", "2026-12-25");
$markdown = new MarkdownExporter("Lab 1 Scores", "2026-12-25");

echo "CSV:\n";
echo $csv->export($rows);

echo "\nMarkdown:\n";
echo $markdown->export($rows);

echo "\nSaved files:\n";
echo saveReport($csv, $rows, "lab1-scores") . "\n";
echo saveReport($markdown, $rows, "lab1-scores") . "\n";

echo "\nErrors that should be caught:\n";
try {
    new ReportExporter("Test", "2026-12-25");
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}
try {
    $csv->export([]);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}
