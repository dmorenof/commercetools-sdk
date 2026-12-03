<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringSetMetaDescriptionAction extends \CommercetoolsSDK\DTOs\Product\TailoringUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $metaDescription;
    /**
     * Whether only the staged `metaDescription` is updated. If `false`, both the current and staged `metaDescription` are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
