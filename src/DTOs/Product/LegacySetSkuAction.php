<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class LegacySetSkuAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'variantId',
    ];

    public string $sku;
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
