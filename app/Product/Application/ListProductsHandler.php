<?php

namespace App\Product\Application;

final readonly class ListProductsHandler
{
    public function __construct(private ProductListReader $reader)
    {
    }

    /** @return list<ProductListItem> */
    public function __invoke(): array
    {
        return $this->reader->all();
    }
}
