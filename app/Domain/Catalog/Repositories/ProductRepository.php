<?php

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\Entities\Product;
use App\Domain\Shared\Repository;
use App\Domain\Shared\ValueObjects\Uuid;

interface ProductRepository extends Repository
{
    public function findByName(string $name): ?Product;
    public function searchByCriteria(array $criteria): array;
    public function save(Product $product): void;
    public function delete(Product $product): void;
}
