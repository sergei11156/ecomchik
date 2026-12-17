<?php

namespace App\Product\API\tests;

use App\Product\API\DeleteProductController;
use App\Product\API\GetProductController;
use App\Product\API\UpdateProductController;
use App\Product\Application\Write\DeleteProductHandler;
use App\Product\Application\Write\UpdateProduct;
use App\Product\Application\Write\UpdateProductHandler;
use App\Product\Infrastructure\FakeProductRepository;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class ProductControllersTest extends TestCase
{
    public function testGetReportsMissingProductAsNotFound(): void
    {
        $controller = new GetProductController();
        $repository = new FakeProductRepository();

        $this->expectException(NotFoundHttpException::class);
        $controller($repository->nextIdentity()->toString(), $repository);
    }

    public function testPatchReportsMissingProductAsNotFound(): void
    {
        $controller = new UpdateProductController();
        $repository = new FakeProductRepository();

        $this->expectException(NotFoundHttpException::class);
        $controller($repository->nextIdentity()->toString(), new UpdateProduct(), new UpdateProductHandler($repository));
    }

    public function testDeleteReportsMissingProductAsNotFound(): void
    {
        $controller = new DeleteProductController();
        $repository = new FakeProductRepository();

        $this->expectException(NotFoundHttpException::class);
        $controller($repository->nextIdentity()->toString(), new DeleteProductHandler($repository));
    }
}
