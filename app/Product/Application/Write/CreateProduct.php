<?php

namespace App\Product\Application\Write;

use App\Product\Domain\Product;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateProduct
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Regex('/\x00/', match: false)]
        #[Assert\Length(max: 255)]
        public string $name,
        #[Assert\NotNull]
        #[Assert\Type('integer')]
        #[Assert\Range(min: 0, max: Product::MAX_PRICE)] public mixed $price,
        #[Assert\NotBlank(allowNull: true)]
        #[Assert\Regex('/\x00/', match: false)]
        #[Assert\Length(max: 255)]
        public ?string $category = null,
        #[Assert\NotBlank(allowNull: true)]
        #[Assert\Regex('/\x00/', match: false)]
        public ?string $description = null,
        #[Assert\PositiveOrZero]
        #[Assert\LessThanOrEqual(PHP_FLOAT_MAX)]
        public ?float $weight = null,
    ) {
    }
}
