<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class ChangeNameAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'name',
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Whether only the staged `name` is updated. If `false`, both the current and staged `name` are updated.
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
