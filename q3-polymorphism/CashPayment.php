<?php
// Name: Sachey Valikem Selorm, Student ID: 22474073, Question 3

declare(strict_types=1);

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}