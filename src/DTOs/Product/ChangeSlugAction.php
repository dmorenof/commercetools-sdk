<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class ChangeSlugAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'slug',
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    /**
     * Whether only the staged `slug` is updated. If `false`, both the current and staged `slug` are updated.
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
