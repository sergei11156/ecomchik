<?php

namespace App\Product\API;

use App\Product\Application\ProductNotFound;
use App\Product\Application\Write\DeleteProductHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DeleteProductController extends AbstractController
{
    #[Route('/products/{id}', name: 'product_delete', methods: ['DELETE'], format: 'json')]
    public function __invoke(string $id, DeleteProductHandler $handler): Response
    {
        $productId = ProductRouteId::parse($id);

        try {
            $handler($productId);
        } catch (ProductNotFound) {
            throw $this->createNotFoundException('Product not found.');
        }

        return new Response(status: Response::HTTP_NO_CONTENT);
    }
}
