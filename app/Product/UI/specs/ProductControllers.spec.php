<?php

use App\Product\Application\Write\DeleteProductHandler;
use App\Product\Application\Write\UpdateProduct;
use App\Product\Application\Write\UpdateProductHandler;
use App\Product\Infrastructure\FakeProductRepository;
use App\Product\UI\DeleteProductController;
use App\Product\UI\GetProductController;
use App\Product\UI\UpdateProductController;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

describe(GetProductController::class, function () {
    it('reports a missing product as not found', function () {
        $controller = new GetProductController();
        expect(fn () => $controller('019b0c54-7b18-7b1f-86cc-3e2e802f7e39', new FakeProductRepository()))
            ->toThrow(NotFoundHttpException::class);
    });
});

describe(UpdateProductController::class, function () {
    it('reports a missing product as not found', function () {
        $repository = new FakeProductRepository();
        $handler = new UpdateProductHandler($repository);
        $controller = new UpdateProductController();
        expect(fn () => $controller($repository->nextIdentity()->toString(), new UpdateProduct(), $handler))
            ->toThrow(NotFoundHttpException::class);
    });
});

describe(DeleteProductController::class, function () {
    it('reports a missing product as not found', function () {
        $repository = new FakeProductRepository();
        $handler = new DeleteProductHandler($repository);
        $controller = new DeleteProductController();
        expect(fn () => $controller($repository->nextIdentity()->toString(), $handler))
            ->toThrow(NotFoundHttpException::class);
    });
});
