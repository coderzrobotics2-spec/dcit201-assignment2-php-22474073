<?php
// Name: Sachey Valikem Selorm, Student ID: 22474073, Question 2

declare(strict_types=1);

require_once 'Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Expires: " . $this->expiryDate;
    }


}