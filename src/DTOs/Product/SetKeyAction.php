<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetKeyAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Value to set. If omitted, any existing value is removed.
     *
     * To update a Product using the [Import API](/api/import-export/overview) and the [Merchant Center](/merchant-center/import-data), the Product `key` must match the pattern `^[A-Za-z0-9_-]{2,256}$`.
     */
    public string $key;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
