<?php

namespace App\Product\UI;

use App\Product\Application\DeleteProductHandler;
use App\Product\Domain\ProductId;
use App\Product\Domain\ProductNotFound;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DeleteProductController extends AbstractController
{
    #[Route('/products/{id}', name: 'product_delete', methods: ['DELETE'], format: 'json')]
    public function __invoke(string $id, DeleteProductHandler $handler): Response
    {
        try {
            $handler(ProductId::fromString($id));
        } catch (\InvalidArgumentException|ProductNotFound) {
            throw $this->createNotFoundException('Product not found.');
        }

        return new Response(status: Response::HTTP_NO_CONTENT);
    }
}
