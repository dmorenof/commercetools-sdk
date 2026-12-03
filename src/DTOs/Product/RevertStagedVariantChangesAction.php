<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class RevertStagedVariantChangesAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'variantId',
    ];

    /**
     * The `id` of the ProductVariant to revert.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
