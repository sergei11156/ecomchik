<?php

namespace App\Product\Infrastructure\Fixtures;

use App\Product\Domain\Product;
use App\Product\Domain\ProductRepositoryInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class ProductFixtures extends Fixture
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    public function load(ObjectManager $manager): void
    {
        foreach ([
            ['Coffee grinder', 1200, 'Appliances', 'Steel burrs', 1.5],
            ['Kettle', 800, 'Appliances', null, null],
            ['Kitchen scale', 950, null, null, null],
        ] as [$name, $price, $category, $description, $weight]) {
            if ($this->products->existsWithName($name)) {
                continue;
            }

            $manager->persist(new Product(
                id: $this->products->nextIdentity(),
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
