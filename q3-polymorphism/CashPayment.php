<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string{
        return 'Cash';
    }

    public function getFee(float $amount): float{
        return 0.0;
    }
}
