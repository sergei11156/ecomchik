<?php

namespace App\Product\Infrastructure;

use App\Product\Application\ProductRepository;
use App\Product\Application\Read\Pagination;
use App\Product\Application\Read\ProductListItem;
use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use Symfony\Component\Uid\Uuid;

final class FakeProductRepository implements ProductRepository
{
    /** @var list<Product> */
    private array $products = [];
    private ?ProductId $lastIdentity = null;

    public function nextIdentity(): ProductId
    {
        return $this->lastIdentity = ProductId::fromString(Uuid::v7()->toRfc4122());
    }

    public function save(Product $product): void
    {
        foreach ($this->products as $index => $existing) {
            if ($existing->id()->toString() === $product->id()->toString()) {
                $this->products[$index] = clone $product;

                return;
            }
        }

        $this->products[] = clone $product;
    }

    public function find(ProductId $id): ?Product
    {
        foreach ($this->products as $product) {
            if ($product->id()->toString() === $id->toString()) {
                return clone $product;
            }
        }

        return null;
    }

    public function remove(Product $product): void
    {
        $this->products = array_values(array_filter(
            $this->products,
            static fn (Product $existing): bool => $existing->id()->toString() !== $product->id()->toString(),
        ));
    }

    public function page(Pagination $pagination): array
    {
        $products = $this->products;
        usort($products, static fn (Product $left, Product $right): int => strcmp($left->id()->toString(), $right->id()->toString()));

        return array_map(
            static fn (Product $product): ProductListItem => new ProductListItem($product->name(), $product->price(), $product->category()),
            array_slice($products, $pagination->offset(), $pagination->limit),
        );
    }

    /** @return list<Product> */
    public function products(): array
    {
        return array_map(static fn (Product $product): Product => clone $product, $this->products);
    }

    public function lastIdentity(): ?ProductId
    {
        return $this->lastIdentity;
    }
}
