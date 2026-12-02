<?php

when('the seller deletes that product through the API', function () {
    $this->client->request('DELETE', '/products/'.$this->productId->toString(), server: ['HTTP_ACCEPT' => 'application/json']);
});

then('the product no longer exists', function () {
    $this->client->request('GET', '/products/'.$this->productId->toString(), server: ['HTTP_ACCEPT' => 'application/json']);
    expect($this->client->getResponse()->getStatusCode())->toBe(404);
});
