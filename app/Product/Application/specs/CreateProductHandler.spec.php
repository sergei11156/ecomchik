<?php

use App\Product\Application\Write\CreateProduct;
use App\Product\Application\Write\CreateProductHandler;
use App\Product\Domain\ProductId;
use App\Product\Infrastructure\FakeProductRepository;

describe(CreateProductHandler::class, function () {
    it('stores a new product and returns its details', function () {
        $repository = new FakeProductRepository();
        $handler = new CreateProductHandler($repository);

        $created = $handler(new CreateProduct(name: 'Coffee grinder', price: 1200, category: 'Appliances'));
        $stored = $repository->find(ProductId::fromString($created->id));

        expect($stored->name())->toBe('Coffee grinder');
        expect($created->price)->toBe(1200);
    });
});
