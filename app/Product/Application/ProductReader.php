<?php

namespace App\Product\Application;

use App\Product\Domain\ProductId;

interface ProductReader
{
    /** @return array{id: string, name: string, price: int, category: ?string, description: ?string, weight: ?float}|null */
    public function find(ProductId $id): ?array;
}
