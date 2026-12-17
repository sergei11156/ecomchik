<?php

namespace App\Product\Application\Write;

use App\Product\Application\ProductDetails;
use App\Product\Application\ProductNotFound;
use App\Product\Domain\ProductId;
use App\Product\Application\ProductRepository;

final readonly class UpdateProductHandler
{
    public function __construct(private ProductRepository $repository)
    {
    }

    public function __invoke(ProductId $id, UpdateProduct $changes): ProductDetails
    {
        $product = $this->repository->find($id) ?? throw new ProductNotFound();

        if ($changes->has('name')) {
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
