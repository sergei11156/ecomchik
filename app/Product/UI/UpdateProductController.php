<?php

namespace App\Product\UI;

use App\Product\Application\GetProductHandler;
use App\Product\Application\UpdateProduct;
use App\Product\Application\UpdateProductHandler;
use App\Product\Domain\ProductId;
use App\Product\Domain\ProductNameAlreadyExists;
use App\Product\Domain\ProductNotFound;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateProductController extends AbstractController
{
    #[Route('/products/{id}', name: 'product_update', methods: ['PATCH'], format: 'json')]
    public function __invoke(string $id, #[MapRequestPayload] UpdateProduct $changes, UpdateProductHandler $handler, GetProductHandler $getProduct): JsonResponse
    {
        try {
            $productId = ProductId::fromString($id);
        } catch (\InvalidArgumentException) {
            throw $this->createNotFoundException('Product not found.');
        }

        try {
            $handler($productId, $changes);
        } catch (ProductNotFound) {
            throw $this->createNotFoundException('Product not found.');
        } catch (ProductNameAlreadyExists $exception) {
            return $this->json(['error' => $exception->getMessage()], Response::HTTP_CONFLICT);
        }

        return $this->json($getProduct($productId));
    }
}
