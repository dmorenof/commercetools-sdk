<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class SetSkuAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Value to set. Must be unique.
     */
    public string $sku;
    /**
     * Whether only the staged `sku` is updated. If `false`, both the current and staged `sku` are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
