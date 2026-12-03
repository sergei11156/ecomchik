<?php

use App\Product\Application\Write\DeleteProductHandler;
use App\Product\Domain\Product;
use App\Product\Infrastructure\FakeProductRepository;

describe(DeleteProductHandler::class, function () {
    it('removes the requested product', function () {
        $repository = new FakeProductRepository();
        $product = new Product($repository->nextIdentity(), 'Coffee grinder', 'Appliances', null, 1200, null);
        $repository->save($product);

        (new DeleteProductHandler($repository))($product->id());

        expect($repository->find($product->id()))->toBeNull();
    });
});
