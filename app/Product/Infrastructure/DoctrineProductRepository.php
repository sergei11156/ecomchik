<?php

namespace App\Product\Infrastructure;

use App\Product\Application\ProductDetails;
use App\Product\Application\ProductRepository;
use App\Product\Application\Read\Pagination;
use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;
use Symfony\Component\Uid\Uuid;

#[AsAlias(ProductRepository::class)]
final readonly class DoctrineProductRepository implements ProductRepository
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

    public function page(Pagination $pagination): array
    {
        $products = $this->entityManager->createQueryBuilder()
            ->select('product')
            ->from(Product::class, 'product')
            ->orderBy('product.id', 'ASC')
            ->setFirstResult($pagination->offset())
            ->setMaxResults($pagination->limit)
            ->getQuery()
            ->getResult();

        return array_map(ProductDetails::fromProduct(...), $products);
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
