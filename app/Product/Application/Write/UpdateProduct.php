<?php

namespace App\Product\Application\Write;

use App\Product\Domain\Product;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final class UpdateProduct
{
    private array $provided = [];

    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Regex('/\x00/', match: false)]
    #[Assert\Length(max: 255)]
    public ?string $name = null {
        set {
            $this->name = $value;
            $this->provided['name'] = true;
        }
    }

    #[Assert\Type('integer')]
    #[Assert\Range(min: 0, max: Product::MAX_PRICE)]
    public mixed $price = null {
        set { $this->price = $value; $this->provided['price'] = true; }
    }

    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Regex('/\x00/', match: false)]
    #[Assert\Length(max: 255)]
    public ?string $category = null {
        set {
            $this->category = $value;
            $this->provided['category'] = true;
        }
    }

    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Regex('/\x00/', match: false)]
    public ?string $description = null {
        set {
            $this->description = $value;
            $this->provided['description'] = true;
        }
    }

    #[Assert\PositiveOrZero]
    #[Assert\LessThanOrEqual(PHP_FLOAT_MAX)]
    public ?float $weight = null {
        set { $this->weight = $value; $this->provided['weight'] = true; }
    }

    public function has(string $field): bool
    {
        return isset($this->provided[$field]);
    }

    #[Assert\Callback]
    public function validate(ExecutionContextInterface $context): void
    {
        foreach (['name', 'price'] as $field) {
            if ($this->has($field) && null === $this->$field) {
                $context->buildViolation('This value should not be null.')->atPath($field)->addViolation();
            }
        }
    }
}
