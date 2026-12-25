<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 2: Inheritance, test program

require_once __DIR__ . "/FoodItem.php";
require_once __DIR__ . "/SmartPhone.php";

$today = "2026-12-25";

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-08-30");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-12-10");
$kettle = new ElectronicItem("Electric Kettle", 180, "EL-001", 12);
$phone = new SmartPhone("Tecno Spark", 2000, "SP-001", 24, 128);

echo "Products:\n";
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "\nExpired on " . $today . "?\n";
echo "Rice: " . ($rice->isExpired($today) ? "yes" : "no") . "\n";
echo "Milk: " . ($milk->isExpired($today) ? "yes" : "no") . "\n";

echo "\nPhone after 10% discount:\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";
echo "SKU: " . $phone->getSku() . ", price: " . $phone->getPrice() . "\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "150% discount: " . $e->getMessage() . "\n";
}

echo "\nIs a SmartPhone a Product?\n";
echo "instanceof Product: " . ($phone instanceof Product ? "yes" : "no") . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class("ElectronicItem") . "\n";
