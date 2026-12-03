<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetResultStats extends \CommercetoolsSDK\DTOs\Product\SearchFacetResult
{
    public const array REQUIRED_FIELDS = [
        'count',
        'max',
        'min',
        'name',
    ];

    /**
     * The total number of values counted that match the facet expression.
     * Format: int64
     */
    public int $count;
    /**
     * The maximum value of the field, scoped to the faceted results.
     */
    public mixed $max;
    /**
     * The average value of the field calculated as `sum` / `count`.
     *
     * Only returned for number fields.
     */
    public mixed $mean;
    /**
     * The minimum value of the field, scoped to the faceted results.
     */
    public mixed $min;
    /**
     * The sum of values of the field that match the [facet expression](ctp:api:type:ProductSearchFacetStatsExpression).
     *
     * Only returned for number fields.
     */
    public mixed $sum;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
