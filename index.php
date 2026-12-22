<?php
// Name: Michael Onyekachi Ejere | ID: 22443926 | Question 2
declare(strict_types=1);

require_once 'Products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-30');
$charger = new ElectronicItem('USB-C Charger', 80, 'EL-001', 6);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 12, 128);

foreach ([$rice, $milk, $charger, $phone] as $item) {
    echo $item->getSummary() . PHP_EOL;
}

$today = date('Y-m-d');
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ' expired: ' . ($food->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;

echo 'Phone is a Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . PHP_EOL;
