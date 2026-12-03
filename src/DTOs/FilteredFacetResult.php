<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class FilteredFacetResult extends \CommercetoolsSDK\DTOs\Facet\Result
{
    public const array REQUIRED_FIELDS = [
        'count',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Number of [ProductVariants](ctp:api:type:ProductVariant) matching the value specified in [filtered facet expression](/api/projects/product-projection-search#filtered-facet-expression).
     * Format: int64
     */
    public int $count;
    /**
     * Number of [Products](ctp:api:type:Product) matching the value specified in [filtered facet expression](/api/projects/product-projection-search#filtered-facet-expression).
     *
     * Present only if the `counting products` [extension](/projects/product-projection-search#counting-products) is enabled.
     * Format: int64
     */
    public int $productCount;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            'productCount' => is_int($value) ? $this->productCount = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
