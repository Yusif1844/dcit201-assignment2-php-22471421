<?php
declare(strict_types=1);

// Name: Abdul Samed Yusif
// Student ID: 22471421
// Question 3: Polymorphism

require_once 'PaymentMethod.php';
require_once 'Network.php';

class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must be 10 digits starting with 0."
            );
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
