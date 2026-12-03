<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class SetKeyAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Value to set. Must be unique.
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
