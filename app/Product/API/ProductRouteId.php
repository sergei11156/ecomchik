<?php

namespace App\Product\API;

use App\Product\Domain\ProductId;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class ProductRouteId
{
    public static function parse(string $id): ProductId
    {
        try {
            return ProductId::fromString($id);
        } catch (\InvalidArgumentException $exception) {
            throw new NotFoundHttpException('Product not found.', $exception);
        }
    }
}
