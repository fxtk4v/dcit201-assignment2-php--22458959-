<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q2: Inheritance

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected string $expiryDate,
    ) {
        parent::__construct($name, $price, $sku);

        if (!$this->isValidDate($expiryDate)) {
            throw new InvalidArgumentException('Expiry date must be a valid date in Y-m-d format.');
        }
    }

    public function isExpired(string $today): bool
    {
        if (!$this->isValidDate($today)) {
            throw new InvalidArgumentException('Today date must be a valid date in Y-m-d format.');
        }

        return $today >= $this->expiryDate;
    }

    // Attempting to override final method 
    // public function getSku(): string
    // {
    //     return 'OVERRIDE-' . parent::getSku();
    // }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }

    private function isValidDate(string $date): bool
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }
}
