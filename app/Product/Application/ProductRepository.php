<?php

namespace App\Product\Application;

use App\Product\Application\Read\Pagination;
use App\Product\Application\Read\ProductListItem;
use App\Product\Domain\Product;
use App\Product\Domain\ProductId;

interface ProductRepository
{
    public function nextIdentity(): ProductId;

    public function find(ProductId $id): ?Product;

    /** @return list<ProductListItem> Products ordered by ID ascending. */
    public function page(Pagination $pagination): array;

    public function save(Product $product): void;

    public function remove(Product $product): void;
}
