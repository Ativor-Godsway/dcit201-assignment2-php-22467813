<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 3: Polymorphism, CardPayment

require_once __DIR__ . "/PaymentMethod.php";

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    // substr with -4 takes the last 4 digits
    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    // 2.5% fee
    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
