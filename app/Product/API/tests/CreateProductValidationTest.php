<?php

namespace App\Product\API\tests;

use App\Product\Application\Write\CreateProduct;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;

final class CreateProductValidationTest extends TestCase
{
    public function testRejectsNegativeAndOverflowingWeights(): void
    {
        $validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();

        foreach ([-1.0, INF] as $weight) {
            $product = new CreateProduct(name: 'Coffee grinder', price: 1200, weight: $weight);
            $violations = $validator->validate($product);

            self::assertCount(1, $violations);
            self::assertSame('weight', $violations[0]->getPropertyPath());
        }
    }
}
