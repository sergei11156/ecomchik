<?php

namespace App\Product\Domain;

final class ProductNameAlreadyExists extends \DomainException
{
    public function __construct(string $name, ?\Throwable $previous = null)
    {
        parent::__construct(sprintf('Product with name "%s" already exists.', $name), 0, $previous);
    }
}
