<?php

namespace App\Product\Application\Read;

final readonly class ProductListItem
{
    public function __construct(
        public string $name,
        public int $price,
        public ?string $category,
    ) {
    }
}
