<?php

use App\Product\UI\ProductRouteId;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

describe(ProductRouteId::class, function () {
    it('reports a malformed route identifier as not found', function () {
        expect(fn () => ProductRouteId::parse('not-a-uuid'))->toThrow(NotFoundHttpException::class);
    });
});
