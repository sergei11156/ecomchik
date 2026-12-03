<?php

namespace App\Product\UI;

use App\Product\Application\GetProductHandler;
use App\Product\Application\ProductDetails;
use App\Product\Domain\ProductId;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpKernel\Attribute\Serialize;
use Symfony\Component\Routing\Attribute\Route;

final class GetProductController extends AbstractController
{
    #[Route('/products/{id}', name: 'product_get', methods: ['GET'], format: 'json')]
    #[Serialize]
    public function __invoke(string $id, GetProductHandler $handler): ProductDetails
    {
        try {
            $productId = ProductId::fromString($id);
        } catch (\InvalidArgumentException) {
            throw $this->createNotFoundException('Product not found.');
        }

        $product = $handler($productId);
        if (null === $product) {
            throw $this->createNotFoundException('Product not found.');
        }

        return $product;
    }
}
