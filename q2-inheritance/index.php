<?php
declare(strict_types=1);

// Name: Abdul Samed Yusif
// Student ID: 22471421
// Question 2: Inheritance - Test Program

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

// Create two food products
$food1 = new FoodItem("Milk", 25.00, "FD001", "2025-10-15");
$food2 = new FoodItem("Rice", 100.00, "FD002", "2027-06-20");

// Create an electronic product
$electronic = new ElectronicItem("Laptop", 5000.00, "EL001", 24);

// Create a smartphone
$phone = new SmartPhone("Samsung Galaxy", 3500.00, "SP001", 12, 256);

// Display product summaries
echo "===== PRODUCT SUMMARIES =====\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\n===== FOOD EXPIRY CHECK =====\n";

echo "Milk expired: ";
var_dump($food1->isExpired("2026-12-29"));

echo "Rice expired: ";
var_dump($food2->isExpired("2026-12-29"));

// Apply discount to smartphone
echo "\n===== APPLYING DISCOUNT =====\n";

echo "Original phone price: GHS " . $phone->getPrice() . "\n";

$phone->applyDiscount(10);

echo "Phone price after 10% discount: GHS " . $phone->getPrice() . "\n";

// Demonstrate inheritance
echo "\n===== INHERITANCE CHECK =====\n";

var_dump($phone instanceof Product);

echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";

echo "\n===== END OF TESTING =====\n";
