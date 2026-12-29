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

