<?php

namespace App\Product\Application;

use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use App\Product\Domain\ProductNameAlreadyExists;
use App\Product\Domain\ProductRepositoryInterface;

class CreateProductHandler
{
    public function __construct(
        private ProductRepositoryInterface $repository
    )
    {
    }

    public function __invoke(CreateProduct $createProduct): ProductId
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

        return $product->id();
    }
}
