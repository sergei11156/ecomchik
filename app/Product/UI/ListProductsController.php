<?php

namespace App\Product\UI;

use App\Product\Application\ListProductsHandler;
use App\Product\Application\Pagination;
use App\Product\Application\ProductListItem;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\Serialize;
use Symfony\Component\Routing\Attribute\Route;

final class ListProductsController extends AbstractController
{
    /** @return list<ProductListItem> */
    #[Route('/products', name: 'product_list', methods: ['GET'], format: 'json')]
    #[Serialize]
    public function __invoke(
        #[MapQueryString(validationFailedStatusCode: Response::HTTP_UNPROCESSABLE_ENTITY, mapWhenEmpty: true)]
        Pagination $pagination,
        ListProductsHandler $handler,
    ): array {
        return $handler($pagination);
    }
}
