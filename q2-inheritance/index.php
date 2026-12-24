<?php
// Name: Sachey Valikem Selorm, Student ID: 22474073, Question 2

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$today = "2026-12-25";

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-01");
$expiredFood = new FoodItem("Expired Milk", 25, "FD-002", "2026-12-20");
$charger = new ElectronicItem("Fast Charger", 150, "EL-001", 12);
$phone = new SmartPhone("Samsung Galaxy", 2500, "SP-001", 24, 256);

echo $rice->getSummary() . PHP_EOL;
echo $expiredFood->getSummary() . PHP_EOL;
echo $charger->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo "Rice expired? " . var_export($rice->isExpired($today), true) . PHP_EOL;
echo "Expired food expired? " . var_export($expiredFood->isExpired($today), true) . PHP_EOL;

echo $phone->getSummary() . PHP_EOL;
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;

echo "Phone is Product? " . var_export($phone instanceof Product, true) . PHP_EOL;
echo "Phone is ElectronicItem? " . var_export($phone instanceof ElectronicItem, true) . PHP_EOL;

echo "Phone parent class: " . get_parent_class($phone) . PHP_EOL;
echo "Grandparent class: " . get_parent_class(get_parent_class($phone)) . PHP_EOL;