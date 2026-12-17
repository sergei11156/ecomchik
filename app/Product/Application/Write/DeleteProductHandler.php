<?php

namespace App\Product\Application\Write;

use App\Product\Application\ProductNotFound;
use App\Product\Domain\ProductId;
use App\Product\Application\ProductRepository;

final readonly class DeleteProductHandler
{
    public function __construct(private ProductRepository $repository)
    {
    }

    public function __invoke(ProductId $id): void
    {
        $product = $this->repository->find($id) ?? throw new ProductNotFound();
        $this->repository->remove($product);
    }
}
