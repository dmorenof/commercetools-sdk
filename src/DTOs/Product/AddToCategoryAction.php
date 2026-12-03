<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class AddToCategoryAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'category',
    ];

    protected const array VALIDATION = [
        'orderHint' => [
            'pattern' => '^0\\.[0-9]*[1-9]$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Category\ResourceIdentifier $category;
    /**
     * A string representing a number between 0 and 1. Must start with `0.` and cannot end with `0`. If omitted, any existing value is removed.
     */
    public string $orderHint {
        set {
            $this->assigning('orderHint', $value);
            $this->orderHint = $value;
        }
    }
    /**
     * Whether only staged `categories` and `categoryOrderHints` are updated. If `false`, both current and staged `categories` and `categoryOrderHints` are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'orderHint' => is_string($value) ? $this->orderHint = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
