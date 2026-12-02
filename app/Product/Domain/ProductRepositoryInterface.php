<?php
namespace App\Product\Domain;

interface ProductRepositoryInterface {
    public function existsWithName(string $name): bool;
    public function nextIdentity(): ProductId;

    public function find(ProductId $id): ?Product;

    public function save(Product $product): void;

    public function remove(Product $product): void;
}
