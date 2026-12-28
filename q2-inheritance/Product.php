<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku,
    ) {
        $this->name = trim($name);
        $this->sku = trim($sku);

        if ($this->name === '') {
            throw new InvalidArgumentException('Product name cannot be empty.');
        }

        if ($this->price < 0) {
            throw new InvalidArgumentException('Product price cannot be negative.');
        }

        if ($this->sku === '') {
            throw new InvalidArgumentException('Product SKU cannot be empty.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    final public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount percent must be between 0 and 100.');
        }

        $this->price -= $this->price * ($percent / 100);
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS%.2f', $this->name, $this->sku, $this->price);
    }
}
