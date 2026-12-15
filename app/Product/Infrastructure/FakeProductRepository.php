<?php

namespace App\Product\Infrastructure;

use App\Product\Application\ProductDetails;
use App\Product\Application\ProductRepository;
use App\Product\Application\Read\Pagination;
use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use Symfony\Component\Uid\Uuid;

final class FakeProductRepository implements ProductRepository
{
    /** @var array<string, Product> */
    private array $products = [];

    public function nextIdentity(): ProductId
    {
        return ProductId::fromString(Uuid::v7()->toRfc4122());
    }

    public function save(Product $product): void
    {
        $this->products[$product->id()->toString()] = clone $product;
    }

    public function find(ProductId $id): ?Product
    {
        $product = $this->products[$id->toString()] ?? null;

        return null === $product ? null : clone $product;
    }

    public function remove(Product $product): void
    {
        unset($this->products[$product->id()->toString()]);
    }

    public function page(Pagination $pagination): array
    {
        $products = $this->products;
        ksort($products, SORT_STRING);

        return array_map(
            ProductDetails::fromProduct(...),
            array_values(array_slice($products, $pagination->offset(), $pagination->limit)),
        );
    }
}
