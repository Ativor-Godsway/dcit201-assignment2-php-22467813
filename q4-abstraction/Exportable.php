<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 4: Abstraction (Report Exporters), interface

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
