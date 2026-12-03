<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SelectionSetKeyAction extends \CommercetoolsSDK\DTOs\Product\SelectionUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * If `key` is absent or `null`, the existing key, if any, will be removed.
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
