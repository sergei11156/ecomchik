<?php

namespace App\Product\Application;

final readonly class ProductListItem
{
    public function __construct(
        public string $name,
        public int $price,
        public ?string $category,
    ) {
    }
}
