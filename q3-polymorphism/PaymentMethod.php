<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q3: Polymorphism

interface PaymentMethod{
    public function getName(): string;

    public function getFee(float $amount): float;
}
