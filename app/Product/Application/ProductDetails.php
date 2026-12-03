<?php

namespace App\Product\Application;

use App\Product\Domain\Product;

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

    public static function fromProduct(Product $product): self
    {
        return new self(
            id: $product->id()->toString(),
            name: $product->name(),
            price: $product->price(),
            category: $product->category(),
            description: $product->description(),
            weight: $product->weight(),
        );
    }
}
