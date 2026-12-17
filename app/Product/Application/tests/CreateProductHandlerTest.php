<?php

namespace App\Product\Application\tests;

use App\Product\Application\Write\CreateProduct;
use App\Product\Application\Write\CreateProductHandler;
use App\Product\Domain\ProductId;
use App\Product\Infrastructure\FakeProductRepository;
use PHPUnit\Framework\TestCase;

final class CreateProductHandlerTest extends TestCase
{
    public function testStoresNewProductAndReturnsDetails(): void
    {
        $repository = new FakeProductRepository();
        $handler = new CreateProductHandler($repository);

        $created = $handler(new CreateProduct(name: 'Coffee grinder', price: 1200, category: 'Appliances'));
        $stored = $repository->find(ProductId::fromString($created->id));

        self::assertSame('Coffee grinder', $stored->name());
        self::assertNull($stored->weight());
        self::assertSame(1200, $created->price);
    }
}
