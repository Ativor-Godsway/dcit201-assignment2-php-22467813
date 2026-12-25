<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 3: Polymorphism, interface for all payment methods

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
