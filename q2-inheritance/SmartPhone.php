<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q2: Inheritance

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        protected string $storageSize,
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        $this->storageSize = trim($storageSize);

        if (!preg_match('/^\d+\s*GB$/', $this->storageSize)) {
            throw new InvalidArgumentException('Storage size must end with GB (e.g., 128GB).');
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageSize}";
    }
}
