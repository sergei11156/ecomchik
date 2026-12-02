<?php

namespace App\Product\Infrastructure;

use App\Product\Application\ProductReader;
use App\Product\Domain\ProductId;

final readonly class FakeProductReader implements ProductReader
{
    /** @param array<string, array{id: string, name: string, price: int, category: ?string, description: ?string, weight: ?float}> $products */
    public function __construct(private array $products = [])
    {
    }

    public function find(ProductId $id): ?array
    {
        return $this->products[$id->toString()] ?? null;
    }
}
