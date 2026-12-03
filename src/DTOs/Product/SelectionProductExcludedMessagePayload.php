<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SelectionProductExcludedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'product',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    public \CommercetoolsSDK\DTOs\Product\VariantExclusion $variantExclusion;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'variantExclusion' => $value instanceof \stdClass ? $this->variantExclusion = new \CommercetoolsSDK\DTOs\Product\VariantExclusion($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
