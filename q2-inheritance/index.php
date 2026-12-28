<?php

declare(strict_types=1);
// Name: Adu-Boahen Samuel
//  Student ID: 22483254 
//  Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$expiredFood = new FoodItem('Fresh Milk 1L', 28.00, 'FD-010', '2026-11-15');
$validFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-30');
$electronics = new ElectronicItem('Campus Kettle', 210.00, 'EL-104', 12);
$phone = new SmartPhone('Pixel 9a', 4500.00, 'SP-302', 24, 256);

echo $expiredFood->getSummary() . PHP_EOL;
echo $validFood->getSummary() . PHP_EOL;
echo $electronics->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "--- Expiry Checks (today: {$today}) ---" . PHP_EOL;
echo $expiredFood->getSku() . ' expired? ' . ($expiredFood->isExpired($today) ? 'true' : 'false') . PHP_EOL;
echo $validFood->getSku() . ' expired? ' . ($validFood->isExpired($today) ? 'true' : 'false') . PHP_EOL;

echo PHP_EOL . "--- Discount on SmartPhone (10%) ---" . PHP_EOL;
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "--- Inheritance Checks ---" . PHP_EOL;
var_dump($phone instanceof SmartPhone);
var_dump($phone instanceof ElectronicItem);
var_dump($phone instanceof Product);
echo 'get_parent_class(SmartPhone): ' . get_parent_class($phone) . PHP_EOL;
echo 'get_parent_class(ElectronicItem): ' . get_parent_class($electronics) . PHP_EOL;