<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public readonly string $bankName;

    public function __construct(string $bankName){
        $this->bankName = $bankName;
    }

    public function getName(): string{
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float{
        return 3.50;
    }
}
