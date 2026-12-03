<?php

use App\Product\Application\Pagination;
use App\Product\Application\ProductListItem;
use App\Kernel;
use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use App\Product\Infrastructure\Persistence\DoctrineProductListReader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\Uid\Uuid;

describe(DoctrineProductListReader::class, function () {
    beforeEach(function () {
        (new Dotenv())->bootEnv(dirname(__DIR__, 3).'/.env');
        $this->kernel = new Kernel('test', true);
        $this->kernel->boot();
        $this->entityManager = $this->kernel->getContainer()->get('test.service_container')->get(EntityManagerInterface::class);
        $this->entityManager->getConnection()->beginTransaction();
        $this->entityManager->createQuery('DELETE FROM '.Product::class.' product')->execute();
        $this->reader = new DoctrineProductListReader($this->entityManager);
    });

    afterEach(function () {
        if (isset($this->entityManager) && $this->entityManager->getConnection()->isTransactionActive()) {
            $this->entityManager->getConnection()->rollBack();
        }
        if (isset($this->kernel)) {
            $this->kernel->shutdown();
        }
    });

    it('reads product details from the database', function () {
        $id = ProductId::fromString(Uuid::v7()->toRfc4122());
        $this->entityManager->persist(new Product($id, 'Coffee grinder', 'Appliances', null, 1200, null));
        $this->entityManager->flush();
        $this->entityManager->clear();

        expect($this->reader->page(new Pagination()))->toBeLike([
            new ProductListItem('Coffee grinder', 1200, 'Appliances'),
        ]);
    });

    it('returns an empty list when no products exist', function () {
        expect($this->reader->page(new Pagination()))->toBe([]);
    });
});
