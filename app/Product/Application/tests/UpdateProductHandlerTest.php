<?php

namespace App\Product\Application\tests;

use App\Product\Application\ProductDetails;
use App\Product\Application\Write\UpdateProduct;
use App\Product\Application\Write\UpdateProductHandler;
use App\Product\Domain\Product;
use App\Product\Infrastructure\FakeProductRepository;
use PHPUnit\Framework\TestCase;

final class UpdateProductHandlerTest extends TestCase
{
    public function testSavesAndReturnsOnlySuppliedChanges(): void
    {
        $repository = new FakeProductRepository();
        $product = new Product($repository->nextIdentity(), 'Coffee grinder', 'Appliances', 'Steel burrs', 1200, 1.5);
        $repository->save($product);
        $changes = new UpdateProduct();
        $changes->name = 'Electric grinder';
        $changes->description = null;

        $result = (new UpdateProductHandler($repository))($product->id(), $changes);

        self::assertEquals(new ProductDetails(
            $product->id()->toString(), 'Electric grinder', 1200, 'Appliances', null, 1.5,
        ), $result);
        $saved = $repository->find($product->id());
        self::assertSame('Electric grinder', $saved->name());
        self::assertNull($saved->description());
        self::assertSame('Appliances', $saved->category());
    }
}
