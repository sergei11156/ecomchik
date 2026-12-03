<?php

use App\Product\Application\Write\UpdateProduct;
use Symfony\Component\Validator\Validation;

describe('Product PATCH validation', function () {
    it('allows omitted required fields and rejects explicit nulls', function () {
        $validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
        $changes = new UpdateProduct();

        expect(count($validator->validate($changes)))->toBe(0);

        $changes->name = null;
        $changes->price = null;
        $violations = $validator->validate($changes);

        expect(count($violations))->toBe(2);
        expect($violations[0]->getPropertyPath())->toBe('name');
        expect($violations[1]->getPropertyPath())->toBe('price');
    });
});
