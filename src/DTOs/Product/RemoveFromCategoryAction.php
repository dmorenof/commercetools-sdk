<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class RemoveFromCategoryAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'category',
    ];

    public \CommercetoolsSDK\DTOs\Category\ResourceIdentifier $category;
    /**
     * Whether only the staged `categories` and `categoryOrderHints` are removed. If `false`, both the current and staged `categories` and `categoryOrderHints` are removed.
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
