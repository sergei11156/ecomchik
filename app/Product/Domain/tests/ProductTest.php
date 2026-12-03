<?php

namespace App\Product\Domain\tests;

use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use PHPUnit\Framework\TestCase;

final class ProductTest extends TestCase
{
    public function testRejectsNegativePriceWhenChangingPrice(): void
    {
        $product = new Product($this->id(), 'Name', null, null, 1200, null);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Product price must be between 0 and 2147483647.');
        $product->changePrice(-1);
    }

    public function testRejectsNegativeWeightWhenChangingWeight(): void
    {
        $product = new Product($this->id(), 'Name', null, null, 1200, null);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Product weight cannot be negative.');
        $product->changeWeight(-0.01);
    }

    public function testAcceptsMaximumPriceAndPreservesItWhenRejectingAHigherPrice(): void
    {
        $product = new Product($this->id(), 'Name', null, null, 2147483647, null);
        $this->expectException(\InvalidArgumentException::class);

        try {
            $product->changePrice(2147483648);
        } finally {
            self::assertSame(2147483647, $product->price());
        }
    }

    public function testAllowsZeroPriceAndWeight(): void
    {
        $product = new Product($this->id(), 'Name', null, null, 0, 0.0);

        self::assertSame(0, $product->price());
        self::assertSame(0.0, $product->weight());
    }

    public function testRejectsNegativePriceOnCreation(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Product price must be between 0 and 2147483647.');
        new Product($this->id(), 'Name', null, null, -1, null);
    }

    public function testRejectsNegativeWeightOnCreation(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Product weight cannot be negative.');
        new Product($this->id(), 'Name', null, null, 1200, -0.01);
    }

    private function id(): ProductId
    {
        return ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e39');
    }
}
