<?php

use App\Product\Application\CreateProduct;
use App\Product\Application\CreateProductHandler;
use App\Product\Domain\Product;
use App\Product\Domain\ProductNameAlreadyExists;
use App\Product\Infrastructure\FakeProductRepository;

describe(CreateProductHandler::class, function () {
    it('rejects a product with an existing name', function () {
        $repository = new FakeProductRepository();
        $repository->save(new Product($repository->nextIdentity(), 'Name', 'Category', null, 1200, null));
        $handler = new CreateProductHandler($repository);

        expect(fn () => $handler(new CreateProduct(name: 'Name', price: 1000, category: 'Category')))
            ->toThrow(ProductNameAlreadyExists::class);
    });
});
