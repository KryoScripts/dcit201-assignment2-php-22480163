<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q2: Inheritance


declare(strict_types = 1);

require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

$today = "2026-12-28";


# Creating two food Items; one expired and one not
$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2025-12-31");

$milk = new FoodItem("Fresh Milk", 45.00, "FD-002", "2027-06-30");


# Creating an electronic item
$laptop = new ElectronicItem("Dell Laptop", 4500.00, "EL-001",24);


# Creating a smartphone
$phone = new SmartPhone("Samsung Galaxy", 2000.00, "SP-001", 12, 256);


echo "=== PRODUCT SUMMARIES ===\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";


echo "\n=== EXPIRY TESTS ===\n";

echo "Rice expired: ";
var_dump($rice->isExpired($today));

echo "Milk expired: ";
var_dump($milk->isExpired($today));



echo "\n=== SMARTPHONE DISCOUNT ===\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";



echo "\n=== INHERITANCE TESTS ===\n";
var_dump($phone instanceof Product);

echo "Parent class: "
    .get_parent_class($phone) . "\n";
