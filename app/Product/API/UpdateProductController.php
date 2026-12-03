<?php

namespace App\Product\API;

use App\Product\Application\ProductDetails;
use App\Product\Application\ProductNotFound;
use App\Product\Application\Write\UpdateProduct;
use App\Product\Application\Write\UpdateProductHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Attribute\Serialize;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateProductController extends AbstractController
{
    #[Route('/products/{id}', name: 'product_update', methods: ['PATCH'], format: 'json')]
    #[Serialize]
    public function __invoke(string $id, #[MapRequestPayload] UpdateProduct $changes, UpdateProductHandler $handler): ProductDetails
    {
        $productId = ProductRouteId::parse($id);

        try {
            return $handler($productId, $changes);
        } catch (ProductNotFound) {
            throw $this->createNotFoundException('Product not found.');
        }
    }
}
