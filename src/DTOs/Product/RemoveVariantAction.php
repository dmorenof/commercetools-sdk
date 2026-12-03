<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class RemoveVariantAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * The `id` of the ProductVariant to remove.
     * Format: int64
     */
    public int $id;
    /**
     * The `sku` of the ProductVariant to remove.
     */
    public string $sku;
    /**
     * Whether only the staged ProductVariant is removed. If `false`, both the current and staged ProductVariant is removed.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_int($value) ? $this->id = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
