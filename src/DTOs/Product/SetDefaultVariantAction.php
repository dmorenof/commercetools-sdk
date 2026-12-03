<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetDefaultVariantAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Whether only the staged `defaultVariant` is updated. If `false`, both the current and staged `defaultVariant` are updated.
     */
    public bool $staged;
    public \CommercetoolsSDK\DTOs\Variant\ResourceIdentifier $variant;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
