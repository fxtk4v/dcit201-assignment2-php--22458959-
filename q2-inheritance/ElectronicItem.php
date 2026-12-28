<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q2: Inheritance

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths,
    ) {
        parent::__construct($name, $price, $sku);

        if ($this->warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months cannot be negative.');
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}
