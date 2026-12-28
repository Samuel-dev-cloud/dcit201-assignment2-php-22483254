<?php

declare(strict_types=1);
// Name: Adu-Boahen Samuel
//  Student ID: 22483254 
//  Question 4



final class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map(
            static fn(string|int $col): string => '"' . str_replace('"', '""', (string) $col) . '"',
            $columns
        ));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            static fn(mixed $val): string => '"' . str_replace('"', '""', (string) $val) . '"',
            array_values($row)
        ));
    }
}