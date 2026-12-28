<?php
declare(strict_types=1);

// Name: Marilyn Dziedzorm Ayitey
// Student ID: 22465498
// Question 2: Inheritance

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "===== FOOD ITEMS =====" . PHP_EOL;

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2027-06-30"
);

$food2 = new FoodItem(
    "Fresh Milk",
    25.00,
    "FD-002",
    "2025-01-15"
);

echo $food1->getSummary() . PHP_EOL;
echo "Expired? ";
var_dump($food1->isExpired("2026-12-28"));

echo $food2->getSummary() . PHP_EOL;
echo "Expired? ";
var_dump($food2->isExpired("2026-12-28"));

echo PHP_EOL . "===== ELECTRONIC ITEMS =====" . PHP_EOL;

$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

echo $laptop->getSummary() . PHP_EOL;

echo PHP_EOL . "===== SMARTPHONE =====" . PHP_EOL;

$phone = new SmartPhone(
    "Samsung Galaxy",
    6500.00,
    "SP-001",
    24,
    256
);

echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "===== APPLYING DISCOUNT =====" . PHP_EOL;

echo "Original phone price: GHS ";
echo number_format($phone->getPrice(), 2) . PHP_EOL;

$phone->applyDiscount(10);

echo "Phone price after 10% discount: GHS ";
echo number_format($phone->getPrice(), 2) . PHP_EOL;

echo PHP_EOL . "===== INHERITANCE TESTS =====" . PHP_EOL;

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "SmartPhone parent class: ";
echo get_parent_class($phone) . PHP_EOL;

echo PHP_EOL . "===== TEST COMPLETE =====" . PHP_EOL;
