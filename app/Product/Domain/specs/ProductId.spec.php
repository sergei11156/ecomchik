<?php

use App\Product\Domain\ProductId;

describe(ProductId::class, function () {
    it('rejects an invalid identifier format', function () {
        // Given: the string does not match the product identifier format.
        // When: creating an identifier from the string.
        // Then: identifier creation is rejected.
        expect(fn () => ProductId::fromString('not-a-uuid'))
            ->toThrow(InvalidArgumentException::class, 'Invalid product ID.');
    });
});
