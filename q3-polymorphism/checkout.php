<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 3: Polymorphism, checkout function

require_once __DIR__ . "/PaymentMethod.php";

// Works for any class that implements PaymentMethod
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf(
        "Amount: GHS %.2f, Method: %s, Fee: GHS %.2f, Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}
