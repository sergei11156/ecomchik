<?php

namespace App\Product\API;

use App\Product\Application\ProductDetails;
use App\Product\Application\Write\CreateProduct;
use App\Product\Application\Write\CreateProductHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Attribute\Serialize;
use Symfony\Component\Routing\Attribute\Route;

final class CreateProductController extends AbstractController
{
    #[Route('/products', name: 'product_create', methods: ['POST'], format: 'json')]
    #[Serialize(code: Response::HTTP_CREATED)]
    public function __invoke(#[MapRequestPayload] CreateProduct $request, CreateProductHandler $handler): ProductDetails
    {
        return $handler($request);
    }
}
