<?php

use App\Product\Application\Pagination;
use App\Product\Application\ProductListItem;
use App\Product\Application\ListProductsHandler;
use App\Product\Infrastructure\FakeProductListReader;

describe(ListProductsHandler::class, function() {
    it('returns the available products', function () {
        // Given: the product list contains two products.
        $products = [
            new ProductListItem('Coffee grinder', 1200, 'Appliances'),
            new ProductListItem('Kettle', 800, 'Appliances'),
        ];
        $reader = new FakeProductListReader($products);

        // When: the product list is requested.
        $handler = new ListProductsHandler($reader);
        $result = $handler(new Pagination());

        // Then: the available products are returned.
        expect($result)->toBe($products);
    });

    it('returns an empty list when there are no products', function () {
        $handler = new ListProductsHandler(new FakeProductListReader());

        expect($handler(new Pagination()))->toBe([]);
    });
});
