<?php

use App\Kernel;
use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use App\Product\Infrastructure\Persistence\DoctrineProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\Uid\Uuid;

describe(DoctrineProductRepository::class, function () {


    it('saves and loads a product from the database', function () {
        // Given: a product with a generated ID.
        $name = 'Product '.Uuid::v7()->toRfc4122();
        $id = ProductId::fromString(Uuid::v7()->toRfc4122());
        $product = new Product($id, $name, 'Category', 'Description', 1200, null);

        // When: the product is saved and loaded again from the database.
        $this->repository->save($product);
        $this->entityManager->clear();
        $saved = $this->entityManager->find(Product::class, $id);

        // Then: the product details are preserved.
        expect($saved)->toBeLike($product);
    });

    it('stores two products with the same name under distinct IDs', function () {
        $name = 'Product '.Uuid::v7()->toRfc4122();
        $firstId = ProductId::fromString(Uuid::v7()->toRfc4122());
        $secondId = ProductId::fromString(Uuid::v7()->toRfc4122());
        $this->repository->save(new Product($firstId, $name, 'Category', null, 1200, null));

        $this->repository->save(new Product($secondId, $name, 'Category', null, 800, null));
        $this->entityManager->clear();

        expect($this->repository->find($firstId)->price())->toBe(1200);
        expect($this->repository->find($secondId)->price())->toBe(800);
    });

    beforeEach(function () {
        (new Dotenv())->bootEnv(dirname(__DIR__, 3).'/.env');
        $this->kernel = new Kernel('test', true);
        $this->kernel->boot();
        $this->entityManager = $this->kernel->getContainer()->get('test.service_container')->get(EntityManagerInterface::class);
        $this->entityManager->getConnection()->beginTransaction();
        $this->repository = new DoctrineProductRepository($this->entityManager);
    });

    afterEach(function () {
        if (isset($this->entityManager) && $this->entityManager->getConnection()->isTransactionActive()) {
            $this->entityManager->getConnection()->rollBack();
        }
        if (isset($this->kernel)) {
            $this->kernel->shutdown();
        }
    });
});
