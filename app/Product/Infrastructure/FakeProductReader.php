<?php

namespace App\Product\Infrastructure;

use App\Product\Application\ProductDetails;
use App\Product\Application\ProductReader;
use App\Product\Domain\ProductId;

final readonly class FakeProductReader implements ProductReader
{
    /** @param array<string, ProductDetails> $products */
    public function __construct(private array $products = [])
    {
    }

    public function find(ProductId $id): ?ProductDetails
    {
        return $this->products[$id->toString()] ?? null;
    }
}
