<?php

declare(strict_types=1);
// Name: Adu-Boahen Samuel
//  Student ID: 22483254 
//  Question 4


function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';

    if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
        throw new RuntimeException('Failed to create output directory.');
    }

    $content = $e->export($rows);
    $filename = $basename . '.' . $e->getFileExtension();
    $fullPath = $dir . '/' . $filename;

    file_put_contents($fullPath, $content . PHP_EOL);

    return 'output/' . $filename;
}