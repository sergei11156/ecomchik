<?php

use App\Product\Domain\Product;
use App\Product\Domain\ProductId;

describe(Product::class, function () {
    it('rejects a negative price when updating a product', function () {
        $id = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e39');
        $product = new Product($id, 'Name', 'Category', null, 1200, null);

        expect(fn () => $product->changePrice(-1))
            ->toThrow(InvalidArgumentException::class, 'Product price must be between 0 and 2147483647.');
    });

    it('rejects a negative weight when updating a product', function () {
        $id = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e39');
        $product = new Product($id, 'Name', 'Category', null, 1200, null);

        expect(fn () => $product->changeWeight(-0.01))
            ->toThrow(InvalidArgumentException::class, 'Product weight cannot be negative.');
    });

    it('accepts the maximum price and rejects a price above it', function () {
        $id = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e39');
        $product = new Product($id, 'Name', null, null, 2147483647, null);

        expect(fn () => $product->changePrice(2147483648))->toThrow(InvalidArgumentException::class);
        expect($product->price())->toBe(2147483647);
    });

    it('allows zero price and weight', function () {
        // Given: the seller creates a free product with zero weight.
        $id = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e39');

        // When: the product is created.
        // Then: the product is accepted.
        expect(new Product($id, 'Name', 'Category', null, 0, 0.0))->toBeAnInstanceOf(Product::class);
    });

    it('rejects a negative price', function () {
        // Given: the seller specified a negative price.
        $id = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e39');

        // When: the seller creates the product.
        // Then: product creation is rejected.
        expect(fn () => new Product($id, 'Name', 'Category', null, -1, null))
            ->toThrow(InvalidArgumentException::class, 'Product price must be between 0 and 2147483647.');
    });

    it('rejects a negative weight', function () {
        // Given: the seller specified a negative weight.
        $id = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e39');

        // When: the seller creates the product.
        // Then: product creation is rejected.
        expect(fn () => new Product($id, 'Name', 'Category', null, 1200, -0.01))
            ->toThrow(InvalidArgumentException::class, 'Product weight cannot be negative.');
    });
});
