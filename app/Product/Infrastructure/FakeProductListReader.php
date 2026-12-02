<?php

namespace App\Product\Infrastructure;

use App\Product\Application\ProductListReader;

final readonly class FakeProductListReader implements ProductListReader
{
    /** @param list<array{name: string, price: int, category: string|null}> $products */
    public function __construct(private array $products = [])
    {
    }

    public function all(): array
    {
        return $this->products;
    }
}
