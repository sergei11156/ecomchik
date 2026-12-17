<?php

namespace App\Product\API;

use App\Product\Application\Write\CreateProduct;
use App\Product\Application\Write\UpdateProduct;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

final readonly class ProductPayloadDenormalizer implements DenormalizerInterface
{
    public function __construct(
        #[Autowire(service: 'serializer.normalizer.object')]
        private DenormalizerInterface $objectNormalizer,
    ) {
    }

    public function getSupportedTypes(?string $format): array
    {
        return [CreateProduct::class => false, UpdateProduct::class => false];
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \is_array($data) && (CreateProduct::class === $type || UpdateProduct::class === $type);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        foreach (['name', 'category', 'description'] as $field) {
            // mb_trim() also strips outer NUL bytes, which the validator must reject.
            if (\is_string($data[$field] ?? null) && !str_contains($data[$field], "\0")) {
                $data[$field] = mb_trim($data[$field]);
            }
        }

        return $this->objectNormalizer->denormalize($data, $type, $format, $context);
    }
}
