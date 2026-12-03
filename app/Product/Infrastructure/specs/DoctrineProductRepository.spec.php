<?php

use App\Product\Application\ProductRepository;
use App\Product\Application\Read\Pagination;
use App\Product\Application\Read\ProductListItem;
use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use App\Product\Infrastructure\DoctrineProductRepository;
use App\Tests\Support\DatabaseSpecs;
use Symfony\Component\Uid\Uuid;

DatabaseSpecs::describe(DoctrineProductRepository::class, function () {
    this('repository', fn () => $this->database->container->get(ProductRepository::class));

    it('saves and loads a product from the database', function () {
        // Given: a product with a generated ID.
        $name = 'Product '.Uuid::v7()->toRfc4122();
        $id = ProductId::fromString(Uuid::v7()->toRfc4122());
        $product = new Product($id, $name, 'Category', 'Description', 1200, null);

        // When: the product is saved and loaded again from the database.
        $this->repository->save($product);
        $this->database->entityManager->clear();
        $saved = $this->repository->find($id);

        // Then: the product details are preserved.
        expect($saved)->toBeLike($product);
    });

    it('pages product details in identifier order', function () {
        $this->database->entityManager->createQuery('DELETE FROM '.Product::class.' product')->execute();
        $first = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e01');
        $second = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e02');
        $this->database->entityManager->persist(new Product($second, 'Coffee grinder', 'Appliances', null, 1200, null));
        $this->database->entityManager->persist(new Product($first, 'Kettle', 'Appliances', null, 800, null));
        $this->database->entityManager->flush();
        $this->database->entityManager->clear();

        $pagination = new Pagination();
        $pagination->limit = 1;
        $pagination->page = 2;
        expect($this->repository->page($pagination))->toBeLike([
            new ProductListItem('Coffee grinder', 1200, 'Appliances'),
        ]);
        $pagination->page = 3;
        expect($this->repository->page($pagination))->toBe([]);
    });

    it('returns an empty list when no products exist', function () {
        $this->database->entityManager->createQuery('DELETE FROM '.Product::class.' product')->execute();
        expect($this->repository->page(new Pagination()))->toBe([]);
    });
});
