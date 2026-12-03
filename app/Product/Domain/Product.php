<?php

namespace App\Product\Domain;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'product')]
#[ORM\UniqueConstraint(name: 'uniq_product_name', columns: ['name'])]
final class Product
{
    public const int MAX_PRICE = (1 << 31) - 1;

    public function __construct(
        #[ORM\Id, ORM\Column(type: 'product_id', length: 36)] private readonly ProductId $id,
        #[ORM\Column(length: 255)] private string $name,
        #[ORM\Column(length: 255, nullable: true)] private string|null $category,
        #[ORM\Column(type: 'text', nullable: true)] private string|null $description,
        #[ORM\Column(type: 'integer')] private int $price,
        #[ORM\Column(type: 'float', nullable: true)] private ?float $weight
    )
    {
        self::validatePrice($price);

        if (null !== $weight && $weight < 0) {
            throw new \InvalidArgumentException('Product weight cannot be negative.');
        }
    }

    public function description(): ?string
    {
        return $this->description;
    }

    public function id(): ProductId
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function price(): int
    {
        return $this->price;
    }

    public function category(): ?string
    {
        return $this->category;
    }

    public function weight(): ?float
    {
        return $this->weight;
    }

    public function rename(string $name): void
    {
        $this->name = $name;
    }

    public function changePrice(int $price): void
    {
        self::validatePrice($price);
        $this->price = $price;
    }

    private static function validatePrice(int $price): void
    {
        if ($price < 0 || $price > self::MAX_PRICE) {
            throw new \InvalidArgumentException(sprintf('Product price must be between 0 and %d.', self::MAX_PRICE));
        }
    }

    public function changeCategory(?string $category): void
    {
        $this->category = $category;
    }

    public function changeDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function changeWeight(?float $weight): void
    {
        if (null !== $weight && $weight < 0) {
            throw new \InvalidArgumentException('Product weight cannot be negative.');
        }

        $this->weight = $weight;
    }
}
