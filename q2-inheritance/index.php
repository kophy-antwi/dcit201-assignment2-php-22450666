<?php
// Name: Antwi Silas
// Student ID: 22450666
// Question 2

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-30');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 6);
$phone = new SmartPhone('Galaxy A15', 1800, 'EL-002', 12, 128);

echo "--- Products ---\n";
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary(), "\n";
}

$today = date('Y-m-d');
echo "\n--- Expiry check ($today) ---\n";
foreach (['FD-001' => $rice, 'FD-002' => $milk] as $sku => $food) {
    echo "$sku: ", $food->isExpired($today) ? 'expired' : 'not expired', "\n";
}

echo "\n--- Phone after 10% discount ---\n";
$phone->applyDiscount(10);
echo $phone->getSummary(), "\n";

echo "\n--- Is a SmartPhone a Product? ---\n";
echo 'instanceof Product: ', $phone instanceof Product ? 'yes' : 'no', "\n";

$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent\n";
echo 'Parent of ', $parent, ': ', get_parent_class($parent), "\n";
