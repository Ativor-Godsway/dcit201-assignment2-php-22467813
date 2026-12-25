<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 3: Polymorphism, CashPayment

require_once __DIR__ . "/PaymentMethod.php";

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    // no fee
    public function getFee(float $amount): float
    {
        return 0;
    }
}
