<?php

namespace App\Product\Infrastructure\tests;

use App\Product\Domain\Product;
use App\Product\Domain\ProductId;
use App\Product\Fixtures\ProductFixtures;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class ProductFixturesTest extends KernelTestCase
{
    public function testLoadsDemoProductsOnceAndPreservesExistingData(): void
    {
        $container = self::getContainer();
        $manager = $container->get(EntityManagerInterface::class);
        $manager->createQuery('DELETE FROM '.Product::class.' product')->execute();
        $id = ProductId::fromString('019b0c54-7b18-7b1f-86cc-3e2e802f7e39');
        $manager->persist(new Product($id, 'Coffee grinder', 'Clearance', null, 990, null));
        $manager->flush();

        $fixture = $container->get(ProductFixtures::class);
        $fixture->load($manager);
        $fixture->load($manager);
        $manager->clear();
        $products = $manager->getRepository(Product::class);
        self::assertSame(4, $products->count());
        self::assertSame(990, $products->find($id)->price());
        self::assertSame(2, $products->count(['name' => 'Coffee grinder']));
    }
}
