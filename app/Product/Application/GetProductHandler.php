<?php

namespace App\Product\Application;

use App\Product\Domain\ProductId;

final readonly class GetProductHandler
{
    public function __construct(private ProductReader $reader)
    {
    }

    public function __invoke(ProductId $id): ?ProductDetails
    {
        return $this->reader->find($id);
    }
}
