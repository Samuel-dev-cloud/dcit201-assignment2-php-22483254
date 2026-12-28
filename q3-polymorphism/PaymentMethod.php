<?php

declare(strict_types=1);
// Name: Adu-Boahen Samuel
//  Student ID: 22483254 
//  Question 3


interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}