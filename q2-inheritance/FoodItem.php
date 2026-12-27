<?php
// Name: Antwi Silas
// Student ID: 22450666
// Question 2

declare(strict_types=1);

require_once 'Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate // Y-m-d
    ) {
        parent::__construct($name, $price, $sku);
    }

    // Still good on the expiry date itself; expired from the next day
    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", expires {$this->expiryDate}";
    }
}
