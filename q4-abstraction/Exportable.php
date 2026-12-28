<?php

declare(strict_types=1);
// Name: Adu-Boahen Samuel
//  Student ID: 22483254 
//  Question 4


interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}