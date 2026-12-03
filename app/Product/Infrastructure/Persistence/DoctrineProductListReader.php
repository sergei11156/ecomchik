<?php

namespace App\Product\Infrastructure\Persistence;

use App\Product\Application\Pagination;
use App\Product\Application\ProductListItem;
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

    public function page(Pagination $pagination): array
    {
        return $this->entityManager->createQueryBuilder()
            ->select('NEW '.ProductListItem::class.'(product.name, product.price, product.category)')
            ->from(Product::class, 'product')
            ->orderBy('product.id', 'ASC')
            ->setFirstResult($pagination->offset())
            ->setMaxResults($pagination->limit)
            ->getQuery()
            ->getResult();
    }
}
