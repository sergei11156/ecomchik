<?php

namespace App\Product\Application;

final readonly class ProductDetails
{
    public function __construct(
        public string $id,
        public string $name,
        public int $price,
        public ?string $category,
        public ?string $description,
        public ?float $weight,
    ) {
    }
}
