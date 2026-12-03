<?php

use App\Product\Domain\Product;
use Symfony\Component\Uid\Uuid;

when('the seller updates the product with padded text', function () {
    $this->client->jsonRequest('PATCH', '/products/'.$this->productId->toString(), [
        'name' => '  Electric grinder  ',
        'category' => '  Appliances  ',
        'description' => "  Steel burrs\nTwo speeds  ",
    ]);
});

given('a product with a description and weight exists', function () {
    $this->productId = $this->repository->nextIdentity();
    $this->repository->save(new Product($this->productId, 'Product '.Uuid::v7()->toRfc4122(), 'Appliances', 'Description', 1200, 2.5));
});

when('the seller updates the product name to {string} and price to {int} through the API', function (string $name, int $price) {
    $this->client->jsonRequest('PATCH', '/products/'.$this->productId->toString(), ['name' => $name, 'price' => $price]);
});

when('the seller updates the product price to {*} through the API', function (int $price) {
    $this->client->jsonRequest('PATCH', '/products/'.$this->productId->toString(), ['price' => $price]);
});

when('the seller clears the product description and weight through the API', function () {
    $this->client->jsonRequest('PATCH', '/products/'.$this->productId->toString(), ['description' => null, 'weight' => null]);
});

when('the seller clears the product name through the API', function () {
    $this->client->jsonRequest('PATCH', '/products/'.$this->productId->toString(), ['name' => null]);
});

when('the seller updates the product weight to {*} through the API', function (int $weight) {
    $this->client->jsonRequest('PATCH', '/products/'.$this->productId->toString(), ['weight' => $weight]);
});

then('the product has name {string}, price {int} and category {string}', function (string $name, int $price, string $category) {
    $this->client->request('GET', '/products/'.$this->productId->toString(), server: ['HTTP_ACCEPT' => 'application/json']);
    expect($this->client->getResponse()->getStatusCode())->toBe(200);
    $data = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($data['name'])->toBe($name);
    expect($data['price'])->toBeLike($price);
    expect($data['category'])->toBe($category);
});

when('the seller updates a product with a name of {int} copies of {string}', function (int $length, string $character) {
    $name = str_repeat('SPACE' === $character ? ' ' : $character, $length);
    $this->client->jsonRequest('PATCH', '/products/'.$this->productId->toString(), ['name' => $name]);
});
