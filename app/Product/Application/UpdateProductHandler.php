<?php

namespace App\Product\Application;

use App\Product\Domain\ProductId;
use App\Product\Domain\ProductNameAlreadyExists;
use App\Product\Domain\ProductNotFound;
use App\Product\Domain\ProductRepositoryInterface;

final readonly class UpdateProductHandler
{
    public function __construct(private ProductRepositoryInterface $repository)
    {
    }

    public function __invoke(ProductId $id, UpdateProduct $changes): ProductDetails
    {
        $product = $this->repository->find($id) ?? throw new ProductNotFound();

        if ($changes->has('name') && $changes->name !== $product->name()) {
            if ($this->repository->existsWithName($changes->name)) {
                throw new ProductNameAlreadyExists($changes->name);
            }
            $product->rename($changes->name);
        }
        if ($changes->has('price')) {
            $product->changePrice($changes->price);
        }
        if ($changes->has('category')) {
            $product->changeCategory($changes->category);
        }
        if ($changes->has('description')) {
            $product->changeDescription($changes->description);
        }
        if ($changes->has('weight')) {
            $product->changeWeight($changes->weight);
        }

        $this->repository->save($product);

        return ProductDetails::fromProduct($product);
    }
}
