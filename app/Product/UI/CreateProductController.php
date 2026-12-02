<?php

namespace App\Product\UI;

use App\Product\Application\CreateProduct;
use App\Product\Application\CreateProductHandler;
use App\Product\Domain\ProductNameAlreadyExists;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class CreateProductController extends AbstractController
{
    #[Route('/products', name: 'product_create', methods: ['POST'], format: 'json')]
    public function __invoke(#[MapRequestPayload] CreateProduct $request, CreateProductHandler $handler): JsonResponse
    {
        try {
            $id = $handler($request);
        } catch (ProductNameAlreadyExists $exception) {
            return $this->json(['error' => $exception->getMessage()], Response::HTTP_CONFLICT);
        }

        return $this->json([
            'id' => $id->toString(),
            'name' => $request->name,
            'price' => $request->price,
            'category' => $request->category,
            'description' => $request->description,
            'weight' => null,
        ], Response::HTTP_CREATED);
    }
}
