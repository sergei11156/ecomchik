<?php

namespace App\Product\Application;

use App\Product\Domain\ProductId;
use App\Product\Domain\ProductNotFound;
use App\Product\Domain\ProductRepositoryInterface;

final readonly class DeleteProductHandler
{
    public function __construct(private ProductRepositoryInterface $repository)
    {
    }

    public function __invoke(ProductId $id): void
    {
        $product = $this->repository->find($id) ?? throw new ProductNotFound();
        $this->repository->remove($product);
    }
}
