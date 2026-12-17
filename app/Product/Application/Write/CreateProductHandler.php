<?php

namespace App\Product\Application\Write;

use App\Product\Application\ProductDetails;
use App\Product\Domain\Product;
use App\Product\Application\ProductRepository;

class CreateProductHandler
{
    public function __construct(
        private ProductRepository $repository
    )
    {
    }

    public function __invoke(CreateProduct $createProduct): ProductDetails
    {
        $product = new Product(
            id: $this->repository->nextIdentity(),
            name: $createProduct->name,
            description: $createProduct->description,
            price: $createProduct->price,
            category: $createProduct->category,
            weight: $createProduct->weight,
        );
        $this->repository->save($product);

        return ProductDetails::fromProduct($product);
    }
}
