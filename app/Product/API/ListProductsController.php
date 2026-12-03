<?php

namespace App\Product\API;

use App\Product\Application\ProductRepository;
use App\Product\Application\Read\Pagination;
use App\Product\Application\Read\ProductListItem;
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
        ProductRepository $repository,
    ): array {
        return $repository->page($pagination);
    }
}
