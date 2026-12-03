<?php

use App\Product\Application\CreateProduct;
use App\Product\Application\CreateProductHandler;
use App\Product\Domain\Product;
use App\Product\Infrastructure\FakeProductRepository;

describe(CreateProductHandler::class, function () {
    it('creates a distinct product with an existing name', function () {
        $repository = new FakeProductRepository();
        $existingId = $repository->nextIdentity();
        $repository->save(new Product($existingId, 'Name', 'Category', null, 1200, null));
        $handler = new CreateProductHandler($repository);

        $created = $handler(new CreateProduct(name: 'Name', price: 1000, category: 'Category'));

        expect($created->name)->toBe('Name');
        expect($created->id === $existingId->toString())->toBeFalse();
    });
});
