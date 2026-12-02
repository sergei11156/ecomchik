<?php

use App\Product\Application\UpdateProduct;
use App\Product\Application\UpdateProductHandler;
use App\Product\Domain\Product;
use App\Product\Domain\ProductNameAlreadyExists;
use App\Product\Domain\ProductNotFound;
use App\Product\Infrastructure\FakeProductRepository;

describe(UpdateProductHandler::class, function () {
    it('updates the requested product', function () {
        $repository = new FakeProductRepository();
        $product = new Product($repository->nextIdentity(), 'Coffee grinder', 'Appliances', null, 1200, null);
        $repository->save($product);
        $changes = new UpdateProduct();
        $changes->name = 'Electric grinder';

        (new UpdateProductHandler($repository))($product->id(), $changes);

        expect($repository->find($product->id())->name())->toBe('Electric grinder');
    });

    it('rejects a name already used by another product', function () {
        $repository = new FakeProductRepository();
        $product = new Product($repository->nextIdentity(), 'Coffee grinder', 'Appliances', null, 1200, null);
        $repository->save($product);
        $repository->save(new Product($repository->nextIdentity(), 'Kettle', 'Appliances', null, 800, null));
        $changes = new UpdateProduct();
        $changes->name = 'Kettle';

        expect(fn () => (new UpdateProductHandler($repository))($product->id(), $changes))->toThrow(ProductNameAlreadyExists::class);
        expect($product->name())->toBe('Coffee grinder');
    });

    it('rejects an unknown product', function () {
        $repository = new FakeProductRepository();
        $id = $repository->nextIdentity();

        expect(fn () => (new UpdateProductHandler($repository))($id, new UpdateProduct()))->toThrow(ProductNotFound::class);
    });
});
