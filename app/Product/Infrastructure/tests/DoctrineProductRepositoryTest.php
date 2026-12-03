<?php

namespace App\Product\Infrastructure\tests;

use App\Product\Application\ProductDetails;
use App\Product\Application\ProductRepository;
use App\Product\Application\Read\Pagination;
use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Uid\Uuid;

final class DoctrineProductRepositoryTest extends KernelTestCase
{
    private ProductRepository $repository;
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $container = self::getContainer();
        $this->repository = $container->get(ProductRepository::class);
        $this->entityManager = $container->get(EntityManagerInterface::class);
    }

    public function testSavesAndLoadsProduct(): void
    {
        // Given: a product with a generated ID.
        $name = 'Product '.Uuid::v7()->toRfc4122();
        $id = ProductId::fromString(Uuid::v7()->toRfc4122());
        $product = new Product($id, $name, 'Category', 'Description', 1200, null);

        // When: the product is saved and loaded again from the database.
        $this->repository->save($product);
        $this->entityManager->clear();
        $saved = $this->repository->find($id);

        // Then: the product details are preserved.
        self::assertEquals($product, $saved);
    }

    public function testPagesProductsInIdentifierOrder(): void
    {
        $this->entityManager->createQuery('DELETE FROM '.Product::class.' product')->execute();
        $first = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e01');
        $second = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e02');
        $this->entityManager->persist(new Product($second, 'Coffee grinder', 'Appliances', null, 1200, null));
        $this->entityManager->persist(new Product($first, 'Kettle', 'Appliances', null, 800, null));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $pagination = new Pagination();
        $pagination->limit = 1;
        $pagination->page = 2;
        self::assertEquals(
            [new ProductDetails($second->toString(), 'Coffee grinder', 1200, 'Appliances', null, null)],
            $this->repository->page($pagination),
        );
        $pagination->page = 3;
        self::assertSame([], $this->repository->page($pagination));
    }

    public function testReturnsAnEmptyPageWhenThereAreNoProducts(): void
    {
        $this->entityManager->createQuery('DELETE FROM '.Product::class.' product')->execute();
        self::assertSame([], $this->repository->page(new Pagination()));
    }
}
