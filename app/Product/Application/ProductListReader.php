<?php

namespace App\Product\Application;

interface ProductListReader
{
    /** @return list<ProductListItem> */
    public function page(Pagination $pagination): array;
}
