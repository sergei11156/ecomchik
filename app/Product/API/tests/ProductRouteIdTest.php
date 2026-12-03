<?php

namespace App\Product\API\tests;

use App\Product\API\ProductRouteId;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class ProductRouteIdTest extends TestCase
{
    public function testReportsMalformedRouteIdentifierAsNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        ProductRouteId::parse('not-a-uuid');
    }
}
