<?php

namespace App\Product\Application;

use App\Product\Domain\ProductId;

final readonly class GetProductHandler
{
    public function __construct(private ProductReader $reader)
    {
    }

    /** @return array{id: string, name: string, price: int, category: ?string, description: ?string, weight: ?float}|null */
    public function __invoke(ProductId $id): ?array
    {
        return $this->reader->find($id);
    }
}
