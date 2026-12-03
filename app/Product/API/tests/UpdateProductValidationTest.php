<?php

namespace App\Product\API\tests;

use App\Product\Application\Write\UpdateProduct;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;

final class UpdateProductValidationTest extends TestCase
{
    public function testRejectsWeightOverflow(): void
    {
        $validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
        $changes = new UpdateProduct();
        $changes->weight = INF;

        $violations = $validator->validate($changes);

        self::assertCount(1, $violations);
        self::assertSame('weight', $violations[0]->getPropertyPath());
    }

    public function testAllowsOmittedRequiredFieldsAndRejectsExplicitNulls(): void
    {
        $validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
        $changes = new UpdateProduct();

        self::assertCount(0, $validator->validate($changes));

        $changes->name = null;
        $changes->price = null;
        $violations = $validator->validate($changes);

        self::assertCount(2, $violations);
        self::assertSame('name', $violations[0]->getPropertyPath());
        self::assertSame('price', $violations[1]->getPropertyPath());
    }
}
