<?php
declare(strict_types=1);

// Name: Abdul Samed Yusif
// Student ID: 22471421
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
