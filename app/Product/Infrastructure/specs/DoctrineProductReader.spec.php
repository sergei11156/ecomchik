<?php

use App\Kernel;
use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use App\Product\Infrastructure\Persistence\DoctrineProductReader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\Uid\Uuid;

describe(DoctrineProductReader::class, function () {
    beforeEach(function () {
        (new Dotenv())->bootEnv(dirname(__DIR__, 3).'/.env');
        $this->kernel = new Kernel('test', true);
        $this->kernel->boot();
        $this->entityManager = $this->kernel->getContainer()->get('test.service_container')->get(EntityManagerInterface::class);
        $this->entityManager->getConnection()->beginTransaction();
        $this->reader = new DoctrineProductReader($this->entityManager);
    });

    afterEach(function () {
        if (isset($this->entityManager) && $this->entityManager->getConnection()->isTransactionActive()) {
            $this->entityManager->getConnection()->rollBack();
        }
        if (isset($this->kernel)) {
            $this->kernel->shutdown();
        }
    });

    it('reads the requested product from the database', function () {
        $id = ProductId::fromString(Uuid::v7()->toRfc4122());
        $name = 'Product '.Uuid::v7()->toRfc4122();
        $this->entityManager->persist(new Product($id, $name, 'Appliances', 'Description', 1200, 2.5));
        $this->entityManager->flush();
        $this->entityManager->clear();

        expect($this->reader->find($id))->toBe([
            'id' => $id->toString(),
            'name' => $name,
            'price' => 1200,
            'category' => 'Appliances',
            'description' => 'Description',
            'weight' => 2.5,
        ]);
    });

    it('returns null for an unknown identifier', function () {
        $id = ProductId::fromString(Uuid::v7()->toRfc4122());

        expect($this->reader->find($id))->toBeNull();
    });
});
