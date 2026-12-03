<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetCategoryOrderHintAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'categoryId',
    ];

    protected const array VALIDATION = [
        'orderHint' => [
            'pattern' => '^0\\.[0-9]*[1-9]$',
        ],
    ];

    /**
     * The `id` of the Category to add the `orderHint`. If this Category is not assigned to the Product, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public string $categoryId;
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
     * Whether only the staged `categoryOrderHints` is updated. If `false`, both the current and staged `categoryOrderHints` are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'categoryId' => is_string($value) ? $this->categoryId = $value : parent::assignMember($name, $value),
            'orderHint' => is_string($value) ? $this->orderHint = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
