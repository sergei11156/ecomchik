<?php

namespace App\Product\Domain;

final class ProductNotFound extends \DomainException
{
    public function __construct()
    {
        parent::__construct('Product not found.');
    }
}
