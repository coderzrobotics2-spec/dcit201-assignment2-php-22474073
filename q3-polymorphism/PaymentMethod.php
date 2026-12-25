<?php
// Name: Sachey Valikem Selorm, Student ID: 22474073, Question 3

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}