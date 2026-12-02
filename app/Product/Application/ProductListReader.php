<?php

namespace App\Product\Application;

interface ProductListReader
{
    /** @return list<array{name: string, price: int, category: string|null}> */
    public function all(): array;
}
