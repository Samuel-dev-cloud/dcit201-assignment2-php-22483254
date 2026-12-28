<?php

declare(strict_types=1);
// Name: Adu-Boahen Samuel
//  Student ID: 22483254 
//  Question 3


final class CardPayment implements PaymentMethod
{
    private readonly string $lastFour;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/\D+/', '', $cardNumber) ?? '';
        if (strlen($digits) < 4) {
            throw new InvalidArgumentException('Card number must have at least 4 digits.');
        }

        $this->lastFour = substr($digits, -4);
    }

    public function getName(): string
    {
        return 'Card ending in ' . $this->lastFour;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
