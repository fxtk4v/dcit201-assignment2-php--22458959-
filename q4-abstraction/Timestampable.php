<?php
declare(strict_types=1);

// Kweku Agyemfra Boateng
// 22458959

// Q4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
