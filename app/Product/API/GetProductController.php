<?php

namespace App\Product\API;

use App\Product\Application\ProductDetails;
use App\Product\Application\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpKernel\Attribute\Serialize;
use Symfony\Component\Routing\Attribute\Route;

final class GetProductController extends AbstractController
{
    #[Route('/products/{id}', name: 'product_get', methods: ['GET'], format: 'json')]
    #[Serialize]
    public function __invoke(string $id, ProductRepository $repository): ProductDetails
    {
        $product = $repository->find(ProductRouteId::parse($id));
        if (null === $product) {
            throw $this->createNotFoundException('Product not found.');
        }

        return ProductDetails::fromProduct($product);
    }
}
