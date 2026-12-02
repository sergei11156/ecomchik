<?php

namespace App\Product\Infrastructure\Persistence;

use App\Product\Application\ProductListReader;
use App\Product\Domain\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias(ProductListReader::class)]
final readonly class DoctrineProductListReader implements ProductListReader
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function all(): array
    {
        return $this->entityManager->createQueryBuilder()
            ->select('product.name', 'product.price', 'product.category')
            ->from(Product::class, 'product')
            ->getQuery()
            ->getArrayResult();
    }
}
