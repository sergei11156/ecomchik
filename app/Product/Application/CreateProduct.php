<?php

namespace App\Product\Application;

use App\Product\Domain\Product;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateProduct
{

    public function __construct(
        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 255)]
        public string $name,
        #[Assert\NotNull]
        #[Assert\Type('integer')]
        #[Assert\Range(min: 0, max: Product::MAX_PRICE)] public mixed $price,
        public ?string $category = null,
        public ?string $description = null,
    )
    {
    }
}
