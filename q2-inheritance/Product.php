<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 2: Inheritance (Campus Shop Products), parent class

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    // final: subclasses cannot override this method
    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price);
    }

    // Written only here, the subclasses inherit it
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be from 0 to 100");
        }
        $this->price = $this->price - ($this->price * $percent / 100);
    }
}
