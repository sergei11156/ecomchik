<?php

namespace App\Product\Infrastructure\Fixtures;

use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach ([
            ['019b0c54-7b18-7b1f-86cc-3e2e802f7001', 'Coffee grinder', 1200, 'Appliances', 'Steel burrs', 1.5],
            ['019b0c54-7b18-7b1f-86cc-3e2e802f7002', 'Kettle', 800, 'Appliances', null, null],
            ['019b0c54-7b18-7b1f-86cc-3e2e802f7003', 'Kitchen scale', 950, null, null, null],
        ] as [$fixtureId, $name, $price, $category, $description, $weight]) {
            $id = ProductId::fromString($fixtureId);
            if (null !== $manager->find(Product::class, $id)) {
                continue;
            }

            $manager->persist(new Product(
                id: $id,
                name: $name,
                category: $category,
                description: $description,
                price: $price,
                weight: $weight,
            ));
        }

        $manager->flush();
    }
}
