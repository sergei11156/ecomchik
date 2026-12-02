<?php

namespace App\Product\Infrastructure\Persistence;

use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use App\Product\Domain\ProductRepositoryInterface;
use App\Product\Domain\ProductNameAlreadyExists;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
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

    public function existsWithName(string $name): bool
    {
        return null !== $this->entityManager->getRepository(Product::class)->findOneBy(['name' => $name]);
    }

    public function find(ProductId $id): ?Product
    {
        return $this->entityManager->find(Product::class, $id);
    }

    public function save(Product $product): void
    {
        $this->entityManager->persist($product);
        try {
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException $exception) {
            if (!str_contains(strtolower($exception->getMessage()), 'uniq_product_name')) {
                throw $exception;
            }

            throw new ProductNameAlreadyExists($product->name(), $exception);
        }
    }

    public function remove(Product $product): void
    {
        $this->entityManager->remove($product);
        $this->entityManager->flush();
    }
}
