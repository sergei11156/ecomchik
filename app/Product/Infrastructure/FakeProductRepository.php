<?php

namespace App\Product\Infrastructure;

use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use App\Product\Domain\ProductRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final class FakeProductRepository implements ProductRepositoryInterface
{
    /** @var list<Product> */
    private array $products = [];
    private ?ProductId $lastIdentity = null;

    public function existsWithName(string $name): bool
    {
        foreach ($this->products as $product) {
            if ($product->name() === $name) {
                return true;
            }
        }

        return false;
    }

    public function nextIdentity(): ProductId
    {
        return $this->lastIdentity = ProductId::fromString(Uuid::v7()->toRfc4122());
    }

    public function save(Product $product): void
    {
        foreach ($this->products as $index => $existing) {
            if ($existing->id()->toString() === $product->id()->toString()) {
                $this->products[$index] = $product;

                return;
            }
        }

        $this->products[] = $product;
    }

    public function find(ProductId $id): ?Product
    {
        foreach ($this->products as $product) {
            if ($product->id()->toString() === $id->toString()) {
                return $product;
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

    /** @return list<Product> */
    public function products(): array
    {
        return $this->products;
    }

    public function lastIdentity(): ?ProductId
    {
        return $this->lastIdentity;
    }
}
