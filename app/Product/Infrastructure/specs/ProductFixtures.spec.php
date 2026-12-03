<?php

use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use App\Product\Fixtures\ProductFixtures;
use App\Tests\Support\DatabaseSpecs;

DatabaseSpecs::describe(ProductFixtures::class, function () {
    it('loads three demo products once and preserves existing data', function () {
        $manager = $this->database->entityManager;
        $manager->createQuery('DELETE FROM '.Product::class.' product')->execute();
        $id = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e39');
        $manager->persist(new Product($id, 'Coffee grinder', 'Clearance', null, 990, null));
        $manager->flush();

        $fixture = $this->database->container->get(ProductFixtures::class);
        $fixture->load($manager);
        $fixture->load($manager);
        $manager->clear();
        $products = $manager->getRepository(Product::class);
        expect($products->count())->toBe(4);
        expect($products->find($id)->price())->toBe(990);
        expect($products->count(['name' => 'Coffee grinder']))->toBe(2);
    });
});
