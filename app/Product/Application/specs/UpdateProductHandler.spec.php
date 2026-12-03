<?php

use App\Product\Application\ProductDetails;
use App\Product\Application\Write\UpdateProduct;
use App\Product\Application\Write\UpdateProductHandler;
use App\Product\Domain\Product;
use App\Product\Infrastructure\FakeProductRepository;

describe(UpdateProductHandler::class, function () {
    it('returns the saved details after applying only the supplied changes', function () {
        $repository = new FakeProductRepository();
        $product = new Product($repository->nextIdentity(), 'Coffee grinder', 'Appliances', 'Steel burrs', 1200, 1.5);
        $repository->save($product);
        $changes = new UpdateProduct();
        $changes->name = 'Electric grinder';
        $changes->description = null;

        $result = (new UpdateProductHandler($repository))($product->id(), $changes);

        expect($result)->toBeLike(new ProductDetails(
            $product->id()->toString(), 'Electric grinder', 1200, 'Appliances', null, 1.5,
        ));
        $saved = $repository->find($product->id());
        expect($saved->name())->toBe('Electric grinder');
        expect($saved->description())->toBeNull();
        expect($saved->category())->toBe('Appliances');
    });
});
