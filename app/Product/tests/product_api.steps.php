<?php

use App\Product\Domain\Product;
use Symfony\Component\HttpFoundation\Response;

given('the catalog is empty', function () {
    $this->database->entityManager->createQuery('DELETE FROM '.Product::class.' product')->execute();
});

given('a coffee grinder exists', function () {
    $this->productId = $this->repository->nextIdentity();
    $this->repository->save(new Product($this->productId, 'Coffee grinder', 'Appliances', 'Steel burrs', 1200, 1.5));
});

when('the seller creates a product with padded text', function () {
    $this->client->jsonRequest('POST', '/products', [
        'name' => '  Coffee grinder  ',
        'price' => 1200,
        'category' => '  Appliances  ',
    ]);
});

then('the response is 201 with the normalized product details', function () {
    $response = $this->client->getResponse();
    expect($response->getStatusCode())->toBe(Response::HTTP_CREATED);
    $details = json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($details)->toHaveKey('id');
    expect($details['id'])->toBeOfType('string');
    expect($details)->toBe([
        'id' => $details['id'],
        'name' => 'Coffee grinder',
        'price' => 1200,
        'category' => 'Appliances',
        'description' => null,
        'weight' => null,
    ]);
});

when('the customer requests the product list', function () {
    $this->client->request('GET', '/products');
});

then('the response is 200 with the product list', function () {
    $response = $this->client->getResponse();
    expect($response->getStatusCode())->toBe(Response::HTTP_OK);
    $products = json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($products)->toBe([
        ['name' => 'Coffee grinder', 'price' => 1200, 'category' => 'Appliances'],
    ]);
});

when('the customer requests its details', function () {
    $this->client->request('GET', '/products/'.$this->productId->toString());
});

then('the response is 200 with the product details', function () {
    $response = $this->client->getResponse();
    expect($response->getStatusCode())->toBe(Response::HTTP_OK);
    $details = json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($details)->toBe([
        'id' => $this->productId->toString(),
        'name' => 'Coffee grinder',
        'price' => 1200,
        'category' => 'Appliances',
        'description' => 'Steel burrs',
        'weight' => 1.5,
    ]);
});

when('the seller renames it and clears its description', function () {
    $this->client->jsonRequest('PATCH', '/products/'.$this->productId->toString(), ['name' => '  Electric grinder  ', 'description' => null]);
});

then('the response is 200 with the updated product details', function () {
    $response = $this->client->getResponse();
    expect($response->getStatusCode())->toBe(Response::HTTP_OK);
    $details = json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($details)->toBe([
        'id' => $this->productId->toString(),
        'name' => 'Electric grinder',
        'price' => 1200,
        'category' => 'Appliances',
        'description' => null,
        'weight' => 1.5,
    ]);
});

then('the changes are stored in the database', function () {
    $this->database->entityManager->clear();
    $stored = $this->repository->find($this->productId);
    expect($stored->name())->toBe('Electric grinder');
    expect($stored->description())->toBeNull();
});

when('the seller deletes it', function () {
    $this->client->request('DELETE', '/products/'.$this->productId->toString());
});

then('the response is 204 and the product is removed', function () {
    $response = $this->client->getResponse();
    expect($response->getStatusCode())->toBe(Response::HTTP_NO_CONTENT);
    expect($response->getContent())->toBe('');
    $this->database->entityManager->clear();
    expect($this->repository->find($this->productId))->toBeNull();
});

when('the seller submits an invalid product', function () {
    $this->client->jsonRequest('POST', '/products', ['name' => '   ', 'price' => 1200]);
});

then('the response status is 422', function () {
    expect($this->client->getResponse()->getStatusCode())->toBe(Response::HTTP_UNPROCESSABLE_ENTITY);
});
