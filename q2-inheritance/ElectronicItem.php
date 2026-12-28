<?php

declare(strict_types=1);
// Name: Adu-Boahen Samuel
//  Student ID: 22483254 
//  Question 2

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths,
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . sprintf(' | Warranty: %d months', $this->warrantyMonths);
    }
}