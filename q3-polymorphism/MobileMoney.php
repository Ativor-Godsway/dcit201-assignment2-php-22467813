<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 3: Polymorphism, MobileMoney

require_once __DIR__ . "/Network.php";
require_once __DIR__ . "/PaymentMethod.php";

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        // 0 followed by 9 more digits = 10 digits
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0");
        }
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    // 1% fee
    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
