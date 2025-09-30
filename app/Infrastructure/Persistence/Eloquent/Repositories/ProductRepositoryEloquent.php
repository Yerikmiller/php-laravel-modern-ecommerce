<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Catalog\Entities\Product;
use App\Domain\Catalog\Repositories\ProductRepository;
use App\Domain\Catalog\ValueObjects\Price;
use App\Domain\Shared\ValueObjects\Uuid;
use App\Infrastructure\Persistence\Eloquent\Models\ProductModel;
use Illuminate\Support\Collection;

class ProductRepositoryEloquent implements ProductRepository
{
    public function all(): Collection
    {
        return ProductModel::all()->map(function (ProductModel $model) {
            return $this->toEntity($model);
        });
    }

    public function find(Uuid $id): ?Product
    {
        $model = ProductModel::find($id->value());
        
        return $model ? $this->toEntity($model) : null;
    }

    public function findByName(string $name): ?Product
    {
        $model = ProductModel::where('name', $name)->first();
        
        return $model ? $this->toEntity($model) : null;
    }

    public function searchByCriteria(array $criteria): array
    {
        $query = ProductModel::query();

        if (isset($criteria['name'])) {
            $query->where('name', 'like', "%{$criteria['name']}%");
        }

        if (isset($criteria['min_price'])) {
            $query->where('price_amount', '>=', $criteria['min_price']);
        }

        if (isset($criteria['max_price'])) {
            $query->where('price_amount', '<=', $criteria['max_price']);
        }

        return $query->get()
            ->map(function (ProductModel $model) {
                return $this->toEntity($model);
            })
            ->toArray();
    }

    public function save(Product $product): void
    {
        ProductModel::updateOrCreate(
            ['id' => $product->getId()->value()],
            [
                'name' => $product->getName(),
                'description' => $product->getDescription(),
                'price_amount' => $product->getPrice()->getAmount(),
                'price_currency' => $product->getPrice()->getCurrency(),
                'stock' => $product->getStock(),
            ]
        );
    }

    public function delete(Product $product): void
    {
        ProductModel::destroy($product->getId()->value());
    }

    private function toEntity(ProductModel $model): Product
    {
        return new Product(
            new Uuid($model->id),
            $model->name,
            $model->description,
            new Price((float) $model->price_amount, $model->price_currency),
            (int) $model->stock
        );
    }
}
