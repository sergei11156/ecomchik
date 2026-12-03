<?php

namespace App\Product\Infrastructure;

use App\Product\Application\ProductListItem;
use App\Product\Application\ProductListReader;

final readonly class FakeProductListReader implements ProductListReader
{
    /** @param list<ProductListItem> $products */
    public function __construct(private array $products = [])
    {
    }

    public function all(): array
    {
        return $this->products;
    }
}
