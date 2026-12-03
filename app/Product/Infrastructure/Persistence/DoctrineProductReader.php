<?php

namespace App\Product\Infrastructure\Persistence;

use App\Product\Application\ProductDetails;
use App\Product\Application\ProductReader;
use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias(ProductReader::class)]
final readonly class DoctrineProductReader implements ProductReader
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function find(ProductId $id): ?ProductDetails
    {
        $product = $this->entityManager->createQueryBuilder()
            ->select('product.name', 'product.price', 'product.category', 'product.description', 'product.weight')
            ->from(Product::class, 'product')
            ->where('product.id = :id')
            ->setParameter('id', $id, 'product_id')
            ->getQuery()
            ->getOneOrNullResult();

        return null === $product ? null : new ProductDetails($id->toString(), ...$product);
    }
}
