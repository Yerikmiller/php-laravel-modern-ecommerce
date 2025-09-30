<?php

namespace App\Application\Services;

use App\Domain\Catalog\Entities\Product;
use App\Domain\Catalog\Repositories\ProductRepository;
use App\Domain\Catalog\ValueObjects\Price;
use App\Domain\Shared\ValueObjects\Uuid;

class ProductService extends BaseService
{
    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function createProduct(
        string $name,
        string $description,
        float $priceAmount,
        string $currency,
        int $stock
    ): Product {
        $product = new Product(
            new Uuid(),
            $name,
            $description,
            new Price($priceAmount, $currency),
            $stock
        );

        $this->productRepository->save($product);
        
        return $product;
    }

    public function updateProductStock(string $productId, int $newStock): void
    {
        $product = $this->productRepository->find(new Uuid($productId));
        
        if (!$product) {
            throw new \RuntimeException('Product not found');
        }

        $product->updateStock($newStock);
        $this->productRepository->save($product);
    }

    public function deleteProduct(Uuid $productId): void
    {
        $product = $this->productRepository->find($productId);
        
        if (!$product) {
            throw new \RuntimeException('Product not found');
        }

        $this->productRepository->delete($product);
    }
}
