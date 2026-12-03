<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SelectionVariantExclusionChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'product',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Product\VariantExclusion $newVariantExclusion;
    public \CommercetoolsSDK\DTOs\Product\VariantExclusion $oldVariantExclusion;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'newVariantExclusion' => $value instanceof \stdClass ? $this->newVariantExclusion = new \CommercetoolsSDK\DTOs\Product\VariantExclusion($value) : parent::assignMember($name, $value),
            'oldVariantExclusion' => $value instanceof \stdClass ? $this->oldVariantExclusion = new \CommercetoolsSDK\DTOs\Product\VariantExclusion($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
