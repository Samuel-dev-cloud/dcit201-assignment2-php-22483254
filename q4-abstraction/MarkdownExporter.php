<?php

declare(strict_types=1);
// Name: Adu-Boahen Samuel
//  Student ID: 22483254 
//  Question 4


final class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', array_map('strval', $columns)) . ' |';
        $divider = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return '## ' . $this->title . PHP_EOL . PHP_EOL . $header . PHP_EOL . $divider;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map('strval', array_values($row))) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . '*' . parent::formatFooter($count) . '*';
    }
}