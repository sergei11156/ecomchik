<?php

use App\Product\Domain\Product;
use Symfony\Component\Uid\Uuid;

given('a product named {string} with price {int} and category {string} exists', function (string $name, int $price, string $category) {
    $this->productId = $this->repository->nextIdentity();
    $this->productDetails = ['name' => $name, 'price' => $price, 'category' => $category];
    $this->repository->save(new Product($this->productId, $name, $category, null, $price, null));
});

given('a product identifier that does not exist', function () {
    $this->productId = $this->repository->nextIdentity();
});

when('the customer requests that product through the API', function () {
    $this->client->request('GET', '/products/'.$this->productId->toString(), server: ['HTTP_ACCEPT' => 'application/json']);
});

then("the API response contains the product's identifier and details", function () {
    $data = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($data)->toBeOfType('array');
    expect($data)->toHaveKey('id')->toHaveKey('name')->toHaveKey('price')->toHaveKey('category')->toHaveKey('description')->toHaveKey('weight');
    expect($data['id'])->toBe($this->productId->toString());
    expect(Uuid::isValid($data['id']))->toBeTrue();
    expect($data['name'])->toBe($this->productDetails['name']);
    expect($data['price'])->toBeLike($this->productDetails['price']);
    expect($data['category'])->toBe($this->productDetails['category']);
    expect($data['description'])->toBeNull();
    expect($data['weight'])->toBeNull();
});
