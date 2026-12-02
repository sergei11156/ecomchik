<?php

namespace App\Product\UI;

use App\Product\Application\ListProductsHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class ListProductsController extends AbstractController
{
    #[Route('/products', name: 'product_list', methods: ['GET'], format: 'json')]
    public function __invoke(ListProductsHandler $handler): JsonResponse
    {
        return $this->json($handler());
    }
}
