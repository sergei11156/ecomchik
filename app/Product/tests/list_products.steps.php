<?php

use PhpSpec\StoryBDD\DataTable;
use App\Product\Domain\Product;

given('the following products exist:', function (DataTable $table) {
    $this->entityManager->createQuery('DELETE FROM '.Product::class.' product')->execute();

    foreach ($table->toArray() as $row) {
        $this->repository->save(new Product(
            $this->repository->nextIdentity(),
            $row['name'],
            $row['category'],
            null,
            (int) $row['price'],
            null,
        ));
    }
});

when('the customer requests the product list through the API', function () {
    $this->client->request('GET', '/products', server: ['HTTP_ACCEPT' => 'application/json']);
});

then('the API response status is {int}', function (int $status) {
    expect($this->client->getResponse()->getStatusCode())->toBe($status);
});

then('the API response contains the following products:', function (DataTable $table) {
    $products = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($products)->toBeOfType('array');

    foreach ($table->toArray() as $expected) {
        $matches = array_filter($products, static function ($product) use ($expected): bool {
            return is_array($product)
                && ($product['name'] ?? null) === $expected['name']
                && ($product['category'] ?? null) === $expected['category']
                && isset($product['price'])
                && is_numeric($product['price'])
                && (float) $product['price'] === (float) $expected['price'];
        });
        expect(count($matches))->toBe(1);
    }
});

given('no products exist', function () {
    $this->entityManager->createQuery('DELETE FROM '.Product::class.' product')->execute();
});

then('the API response contains an empty product list', function () {
    $products = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($products)->toBe([]);
});

when('the customer requests the product list with query {string}', function (string $query) {
    $this->client->request('GET', '/products?'.$query, server: ['HTTP_ACCEPT' => 'application/json']);
});

then('the API response contains exactly {int} product', function (int $count) {
    $products = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect(count($products))->toBe($count);
});
