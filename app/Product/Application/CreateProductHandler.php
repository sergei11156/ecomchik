<?php

namespace App\Product\Application;

use App\Product\Domain\Product;
use App\Product\Domain\ProductNameAlreadyExists;
use App\Product\Domain\ProductRepositoryInterface;

class CreateProductHandler
{
    public function __construct(
        private ProductRepositoryInterface $repository
    )
    {
    }

    public function __invoke(CreateProduct $createProduct): ProductDetails
    {
        if ($this->repository->existsWithName($createProduct->name)) {
            throw new ProductNameAlreadyExists($createProduct->name);
        }

        $product = new Product(
            id: $this->repository->nextIdentity(),
            name: $createProduct->name,
            description: $createProduct->description,
            price: $createProduct->price,
            category: $createProduct->category,
            weight: null,
        );
        $this->repository->save($product);

        return new ProductDetails(
            id: $product->id()->toString(),
            name: $product->name(),
            price: $product->price(),
            category: $product->category(),
            description: $product->description(),
            weight: $product->weight(),
        );
    }
}
