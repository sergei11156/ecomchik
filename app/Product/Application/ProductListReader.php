<?php

namespace App\Product\Application;

interface ProductListReader
{
    /** @return list<ProductListItem> */
    public function all(): array;
}
