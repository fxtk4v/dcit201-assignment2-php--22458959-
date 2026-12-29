<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q3: Polymorphism

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Method: %s | Amount: GHS%.2f | Fee: GHS%.2f | Total: GHS%.2f',
        $method->getName(),
        $amount,
        $fee,
        $total,
    );
}

$paymentMethods = [
    new MobileMoney(Network::MTN, '0557082333'),
    new CardPayment('3281993777714517'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;
foreach ($paymentMethods as $method) {
    echo checkout($method, 200) . PHP_EOL;
    $totalFees += $method->getFee(200);
}

echo PHP_EOL . sprintf('Total Fees: GHS%.2f', $totalFees) . PHP_EOL;

echo PHP_EOL;
try {
    new MobileMoney(Network::MTN, '1241234567');
} catch (InvalidArgumentException $e) {
    echo 'error: ' . $e->getMessage() . PHP_EOL;
}

