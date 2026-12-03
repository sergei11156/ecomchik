<?php

namespace App\Product\Application;

final readonly class ListProductsHandler
{
    public function __construct(private ProductListReader $reader)
    {
    }

    /** @return list<ProductListItem> */
    public function __invoke(Pagination $pagination): array
    {
        return $this->reader->page($pagination);
    }
}
