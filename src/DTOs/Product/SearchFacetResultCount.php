<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetResultCount extends \CommercetoolsSDK\DTOs\Product\SearchFacetResult
{
    public const array REQUIRED_FIELDS = [
        'name',
        'value',
    ];

    /**
     * Number of Products (or Product Variants) matching the query.
     * Format: int64
     */
    public int $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'value' => is_int($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
