<?php

use App\Product\Application\ListProductsHandler;
use App\Product\Infrastructure\FakeProductListReader;

describe(ListProductsHandler::class, function() {
    it('returns the available products', function () {
        // Given: the product list contains two products.
        $products = [
            ['name' => 'Coffee grinder', 'price' => 1200, 'category' => 'Appliances'],
            ['name' => 'Kettle', 'price' => 800, 'category' => 'Appliances'],
        ];
        $reader = new FakeProductListReader($products);

        // When: the product list is requested.
        $handler = new ListProductsHandler($reader);
        $result = $handler();

        // Then: the available products are returned.
        expect($result)->toBe($products);
    });

    it('returns an empty list when there are no products', function () {
        $handler = new ListProductsHandler(new FakeProductListReader());

        expect($handler())->toBe([]);
    });
});
