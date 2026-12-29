<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber){
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string{
        return 'Card (********' . substr($this->cardNumber, -4) . ')';
    }

    public function getFee(float $amount): float{
        return $amount * 0.025;
    }
}
