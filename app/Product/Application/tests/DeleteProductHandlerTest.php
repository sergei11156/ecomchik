<?php

namespace App\Product\Application\tests;

use App\Product\Application\Write\DeleteProductHandler;
use App\Product\Domain\Product;
use App\Product\Infrastructure\FakeProductRepository;
use PHPUnit\Framework\TestCase;

final class DeleteProductHandlerTest extends TestCase
{
    public function testRemovesRequestedProduct(): void
    {
        $repository = new FakeProductRepository();
        $product = new Product($repository->nextIdentity(), 'Coffee grinder', 'Appliances', null, 1200, null);
        $repository->save($product);

        (new DeleteProductHandler($repository))($product->id());

        self::assertNull($repository->find($product->id()));
    }
}
