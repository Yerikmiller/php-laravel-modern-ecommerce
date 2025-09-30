<?php

namespace App\Domain\Catalog\ValueObjects;

class Price
{
    private float $amount;
    private string $currency;

    public function __construct(float $amount, string $currency = 'USD')
    {
        if ($amount < 0) {
            throw new \InvalidArgumentException('Price cannot be negative');
        }
        
        $this->amount = $amount;
        $this->currency = $currency;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function add(Price $price): self
    {
        if ($this->currency !== $price->getCurrency()) {
            throw new \InvalidArgumentException('Cannot add prices with different currencies');
        }

        return new self($this->amount + $price->getAmount(), $this->currency);
    }

    public function subtract(Price $price): self
    {
        if ($this->currency !== $price->getCurrency()) {
            throw new \InvalidArgumentException('Cannot subtract prices with different currencies');
        }

        return new self($this->amount - $price->getAmount(), $this->currency);
    }

    public function multiply(float $multiplier): self
    {
        return new self($this->amount * $multiplier, $this->currency);
    }

    public function __toString(): string
    {
        return sprintf('%s %.2f', $this->currency, $this->amount);
    }
}
