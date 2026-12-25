<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 4: Abstraction, saveReport function

require_once __DIR__ . "/Exportable.php";

function saveReport(Exportable $e, array $rows, string $basename): string
{
    // __DIR__ is the folder this file is in
    if (!is_dir(__DIR__ . "/output")) {
        mkdir(__DIR__ . "/output");
    }
    $path = "output/" . $basename . "." . $e->getFileExtension();
    file_put_contents(__DIR__ . "/" . $path, $e->export($rows));
    return $path;
}
