<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q2: Inheritance

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';


$food1 = new FoodItem('Even Skimmed Milk 1L', 60.00, 'FD-442', '2026-12-20');
$food2 = new FoodItem('Nestle Milo 800g', 105.00, 'FD-172', '2027-06-01');
$electronic = new ElectronicItem('Blender', 350.00, 'EL-201', 12);
$smartPhone = new SmartPhone('Samsung Galaxy S25', 14000.00, 'SP-718', 24, '256GB');


$today = '2026-12-28';
echo $food1->getSku() . ' expired: ' . ($food1->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo $food2->getSku() . ' expired: ' . ($food2->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

echo PHP_EOL;
echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $smartPhone->getSummary() . PHP_EOL;


$smartPhone->applyDiscount(25);
echo PHP_EOL . 'SmartPhone after 25% discount:' . PHP_EOL;
echo $smartPhone->getSummary() . PHP_EOL;


echo PHP_EOL;
echo '$smartPhone instanceof Product: ' . ($smartPhone instanceof Product ? 'true' : 'false') . PHP_EOL;
echo '$smartPhone instanceof ElectronicItem: ' . ($smartPhone instanceof ElectronicItem ? 'true' : 'false') . PHP_EOL;

$parent = get_parent_class($smartPhone);
$grandParent = $parent !== false ? get_parent_class($parent) : false;
echo 'get_parent_class($smartPhone): ' . ($parent ?: 'none') . PHP_EOL;
echo 'get_parent_class(' . $parent . '): ' . ($grandParent ?: 'none') . PHP_EOL;
