<?php

use App\Product\Application\ProductDetails;
use App\Product\Application\GetProductHandler;
use App\Product\Domain\ProductId;
use App\Product\Infrastructure\FakeProductReader;

describe(GetProductHandler::class, function () {
    it('returns the requested product', function () {
        $id = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e39');
        $product = new ProductDetails($id->toString(), 'Coffee grinder', 1200, 'Appliances', null, null);
        $handler = new GetProductHandler(new FakeProductReader([$id->toString() => $product]));

        expect($handler($id))->toBe($product);
    });

    it('returns null when the product does not exist', function () {
        $id = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e39');
        $handler = new GetProductHandler(new FakeProductReader());

        expect($handler($id))->toBeNull();
    });
});
