<?php

namespace App\Product\Tests;

use App\Product\Application\ProductRepository;
use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class ProductApiTest extends WebTestCase
{
    private KernelBrowser $client;
    private ProductRepository $repository;
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $this->client = self::createClient();
        $container = self::getContainer();
        $this->repository = $container->get(ProductRepository::class);
        $this->entityManager = $container->get(EntityManagerInterface::class);
    }

    public function testCreatesProductAndNormalizesText(): void
    {
        $this->client->jsonRequest('POST', '/products', [
            'name' => " \u{00A0}Coffee grinder\u{2003}",
            'price' => 1200,
            'category' => '  Appliances  ',
            'weight' => 1.5,
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);
        $details = $this->responseJson();
        self::assertArrayHasKey('id', $details);
        self::assertIsString($details['id']);
        self::assertSame([
            'id' => $details['id'],
            'name' => 'Coffee grinder',
            'price' => 1200,
            'category' => 'Appliances',
            'description' => null,
            'weight' => 1.5,
        ], $details);

        $this->entityManager->clear();
        $stored = $this->repository->find(ProductId::fromString($details['id']));
        self::assertSame(1.5, $stored->weight());
    }

    public function testListsProducts(): void
    {
        $this->entityManager->createQuery('DELETE FROM '.Product::class.' product')->execute();
        $id = $this->saveCoffeeGrinder();

        $this->client->request('GET', '/products');

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
        self::assertSame([
            [
                'id' => $id->toString(),
                'name' => 'Coffee grinder',
                'price' => 1200,
                'category' => 'Appliances',
                'description' => 'Steel burrs',
                'weight' => 1.5,
            ],
        ], $this->responseJson());
    }

    public function testGetsProductDetails(): void
    {
        $id = $this->saveCoffeeGrinder();

        $this->client->request('GET', '/products/'.$id->toString());

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
        self::assertSame([
            'id' => $id->toString(),
            'name' => 'Coffee grinder',
            'price' => 1200,
            'category' => 'Appliances',
            'description' => 'Steel burrs',
            'weight' => 1.5,
        ], $this->responseJson());
    }

    public function testUpdatesAndStoresProductDetails(): void
    {
        $id = $this->saveCoffeeGrinder();

        $this->client->jsonRequest('PATCH', '/products/'.$id->toString(), [
            'name' => "\u{202F}Electric grinder \u{00A0}",
            'description' => null,
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
        self::assertSame([
            'id' => $id->toString(),
            'name' => 'Electric grinder',
            'price' => 1200,
            'category' => 'Appliances',
            'description' => null,
            'weight' => 1.5,
        ], $this->responseJson());

        $this->entityManager->clear();
        $stored = $this->repository->find($id);
        self::assertSame('Electric grinder', $stored->name());
        self::assertNull($stored->description());
    }

    public function testDeletesProduct(): void
    {
        $id = $this->saveCoffeeGrinder();

        $this->client->request('DELETE', '/products/'.$id->toString());

        self::assertResponseStatusCodeSame(Response::HTTP_NO_CONTENT);
        self::assertSame('', $this->client->getResponse()->getContent());
        $this->entityManager->clear();
        self::assertNull($this->repository->find($id));
    }

    public static function invalidText(): iterable
    {
        yield 'blank name' => ['name', "\u{00A0}"];
        yield 'blank category' => ['category', " \u{2003}\t"];
        yield 'blank description' => ['description', "\u{202F}\n"];
        yield 'NUL in name' => ['name', "A\0B"];
        yield 'NUL in category' => ['category', "A\0B"];
        yield 'NUL in description' => ['description', "A\0B"];
        yield 'trailing NUL' => ['name', "A\0"];
    }

    #[DataProvider('invalidText')]
    public function testRejectsInvalidTextOnCreate(string $field, string $value): void
    {
        $this->client->jsonRequest('POST', '/products', [$field => $value] + ['name' => 'Coffee grinder', 'price' => 1200]);

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[DataProvider('invalidText')]
    public function testRejectsInvalidTextOnUpdate(string $field, string $value): void
    {
        $id = $this->saveCoffeeGrinder();
        $this->client->jsonRequest('PATCH', '/products/'.$id->toString(), [$field => $value]);

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    private function saveCoffeeGrinder(): ProductId
    {
        $id = $this->repository->nextIdentity();
        $this->repository->save(new Product($id, 'Coffee grinder', 'Appliances', 'Steel burrs', 1200, 1.5));

        return $id;
    }

    private function responseJson(): array
    {
        return json_decode($this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    }
}
