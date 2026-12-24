<?php
// Name: Sachey Valikem Selorm, Student ID: 22474073 , Question 1

declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(public readonly string $studentId, private string $name)
    {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("ID must be exactly 8 digits.");
        }
    }
}