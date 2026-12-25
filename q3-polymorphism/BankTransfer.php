<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 3: Polymorphism, BankTransfer

require_once __DIR__ . "/PaymentMethod.php";

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    // same fee for every amount
    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
