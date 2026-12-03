<?php

use PhpSpec\StoryBDD\DataTable;

use App\Kernel;
use App\Product\Domain\Product;
use App\Product\Domain\ProductRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

beforeScenario(function () {
    (new Dotenv())->bootEnv(dirname(__DIR__, 2).'/.env');
    $this->kernel = new Kernel('test', true);
    $this->client = new KernelBrowser($this->kernel);
    $this->client->disableReboot();
    $this->kernel->boot();
    $container = $this->kernel->getContainer()->get('test.service_container');
    $this->entityManager = $container->get(EntityManagerInterface::class);
    $this->repository = $container->get(ProductRepositoryInterface::class);
    $this->entityManager->getConnection()->beginTransaction();
});

afterScenario(function () {
    if (isset($this->entityManager) && $this->entityManager->getConnection()->isTransactionActive()) {
        $this->entityManager->getConnection()->rollBack();
    }
    if (isset($this->kernel)) {
        $this->kernel->shutdown();
    }
});

given('no product named {string} exists', function (string $name) {
    expect($this->repository->existsWithName($name))->toBeFalse();
});

when('the seller creates a product with padded text', function () {
    $this->client->jsonRequest('POST', '/products', [
        'name' => '  Electric grinder  ',
        'price' => 1200,
        'category' => '  Appliances  ',
        'description' => "  Steel burrs\nTwo speeds  ",
    ]);
});

then('the response contains normalized product text', function () {
    $data = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($data['name'])->toBe('Electric grinder');
    expect($data['category'])->toBe('Appliances');
    expect($data['description'])->toBe("Steel burrs\nTwo speeds");
});

given('a product named {string} exists', function (string $name) {
    $this->repository->save(new Product($this->repository->nextIdentity(), $name, 'Appliances', null, 1200, null));
});

when('the seller creates a product named {string} with price {*} and category {string}', function (string $name, int $price, string $category) {
    $this->request = ['name' => $name, 'price' => $price, 'category' => $category];
    $this->client->jsonRequest('POST', '/products', $this->request);
});

then('the product is created and the response contains its details', function () {
    expect($this->client->getResponse()->getStatusCode())->toBe(Response::HTTP_CREATED);
    $data = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($data)->toBeOfType('array')->toHaveKey('id')->toHaveKey('name')->toHaveKey('price')->toHaveKey('category');
    expect($data['id'])->toBeOfType('string');
    expect(Uuid::isValid($data['id']))->toBeTrue();
    expect($data['name'])->toBe($this->request['name']);
    expect($data['price'])->toBeLike($this->request['price']);
    expect($data['category'])->toBe($this->request['category']);
});

then('the product description and weight are not specified', function () {
    $data = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($data)->toBeOfType('array')->toHaveKey('description')->toHaveKey('weight');
    expect($data['description'])->toBeNull();
    expect($data['weight'])->toBeNull();
});

then('creation is rejected with status 409 and a duplicate name message', function () {
    expect($this->client->getResponse()->getStatusCode())->toBe(Response::HTTP_CONFLICT);
    $data = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($data)->toBe(['error' => sprintf('Product with name "%s" already exists.', $this->request['name'])]);
});

then('creation is rejected with status 422', function () {
    expect($this->client->getResponse()->getStatusCode())->toBe(Response::HTTP_UNPROCESSABLE_ENTITY);
});

when('the seller creates a product named {string} with price {int} and no category', function (string $name, int $price) {
    $this->client->jsonRequest('POST', '/products', ['name' => $name, 'price' => $price]);
});

then('the product is created without a category', function () {
    expect($this->client->getResponse()->getStatusCode())->toBe(Response::HTTP_CREATED);
    $data = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($data)->toHaveKey('category');
    expect($data['category'])->toBeNull();
});

when('the seller creates a product with price {*}', function (string $price) {
    $this->client->jsonRequest('POST', '/products', ['name' => 'Price test', 'price' => json_decode($price, true, flags: JSON_THROW_ON_ERROR)]);
});

then('creation is rejected with a client error', function () {
    $status = $this->client->getResponse()->getStatusCode();
    expect($status >= 400 && $status < 500)->toBeTrue();
});

then('the product is created with price {int}', function (int $price) {
    expect($this->client->getResponse()->getStatusCode())->toBe(Response::HTTP_CREATED);
    $data = json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($data['price'])->toBe($price);
});

when('the seller creates a product with a name of {int} copies of {string}', function (int $length, string $character) {
    $name = str_repeat('SPACE' === $character ? ' ' : $character, $length);
    $this->client->jsonRequest('POST', '/products', ['name' => $name, 'price' => 100]);
});
