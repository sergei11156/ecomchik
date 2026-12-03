<?php

namespace App\Product\Application;

use App\Product\Domain\ProductId;

interface ProductReader
{
    public function find(ProductId $id): ?ProductDetails;
}
