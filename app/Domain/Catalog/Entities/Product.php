<?php

namespace App\Domain\Catalog\Entities;

use App\Domain\Shared\Entity;
use App\Domain\Shared\ValueObjects\Uuid;
use App\Domain\Catalog\ValueObjects\Price;

class Product extends Entity
{
    private string $name;
    private string $description;
    private Price $price;
    private int $stock;

    public function __construct(
        Uuid $id,
        string $name,
        string $description,
        Price $price,
        int $stock
    ) {
        parent::__construct($id);
        $this->name = $name;
        $this->description = $description;
        $this->price = $price;
        $this->stock = $stock;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPrice(): Price
    {
        return $this->price;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function updateStock(int $quantity): void
    {
        if ($quantity < 0) {
            throw new \InvalidArgumentException('Stock quantity cannot be negative');
        }
        $this->stock = $quantity;
    }
}
