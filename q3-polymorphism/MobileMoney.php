<?php

declare(strict_types=1);
// Name: Adu-Boahen Samuel
//  Student ID: 22483254 
//  Question 3

final class MobileMoney implements PaymentMethod
{
    public function __construct(
        private readonly Network $network,
        private readonly string $phone,
    ) {
        if (!preg_match('/^0\d{9}$/', $this->phone)) {
            throw new InvalidArgumentException(
                'Phone number must be 10 digits starting with 0.'
            );
        }
    }

    public function getName(): string
    {
        return sprintf('Mobile Money (%s - %s)', $this->network->value, $this->phone);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}