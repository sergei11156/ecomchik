<?php

namespace App\Product\Domain\tests;

use App\Product\Domain\ProductId;
use PHPUnit\Framework\TestCase;

final class ProductIdTest extends TestCase
{
    public function testRejectsInvalidIdentifierFormat(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid product ID.');
        ProductId::fromString('not-a-uuid');
    }
}
