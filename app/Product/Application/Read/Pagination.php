<?php

namespace App\Product\Application\Read;

use Symfony\Component\Validator\Constraints as Assert;

final class Pagination
{
    #[Assert\Range(min: 1, max: 10000)]
    public int $page = 1;

    #[Assert\Range(min: 1, max: 100)]
    public int $limit = 20;

    public function offset(): int
    {
        return ($this->page - 1) * $this->limit;
    }
}
