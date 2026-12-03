<?php

namespace App\Product\Infrastructure\Persistence;

use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use App\Product\Domain\ProductRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;
use Symfony\Component\Uid\Uuid;

#[AsAlias(ProductRepositoryInterface::class)]
final readonly class DoctrineProductRepository implements ProductRepositoryInterface
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function nextIdentity(): ProductId
    {
        return ProductId::fromString(Uuid::v7()->toRfc4122());
    }

    public function find(ProductId $id): ?Product
    {
        return $this->entityManager->find(Product::class, $id);
    }

    public function save(Product $product): void
    {
        $this->entityManager->persist($product);
        $this->entityManager->flush();
    }

    public function remove(Product $product): void
    {
        $this->entityManager->remove($product);
        $this->entityManager->flush();
    }
}
