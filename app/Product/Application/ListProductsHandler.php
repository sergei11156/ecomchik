<?php

namespace App\Product\Application;

final readonly class ListProductsHandler
{
    public function __construct(private ProductListReader $reader)
    {
    }

    /** @return list<array{name: string, price: int, category: string|null}> */
    public function __invoke(): array
    {
        return $this->reader->all();
    }
}
