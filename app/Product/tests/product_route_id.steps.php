<?php

when('the customer sends a {string} request for a malformed product identifier', function (string $method) {
    $this->client->jsonRequest($method, '/products/not-a-uuid', ['price' => 1200]);
});

when('the seller sends an invalid patch for a malformed product identifier', function () {
    $this->client->jsonRequest('PATCH', '/products/not-a-uuid', ['price' => -1]);
});
