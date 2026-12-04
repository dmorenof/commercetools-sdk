<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Facet;

final class Term extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'count',
        'term',
    ];

    /**
     * Number of [ProductVariants](ctp:api:type:ProductVariant) for which the `term` applies.
     * Format: int64
     */
    public int $count;
    /**
     * Number of [Products](ctp:api:type:Product) for which the `term` applies.
     * Only available if the `counting products` [extension](/api/projects/product-projection-search#counting-products) is enabled.
     * Format: int64
     */
    public int $productCount;
    /**
     * Value for the field specified in the [term facet expression](/api/projects/product-projection-search#term-facet-expression) for which at least one [ProductVariant](ctp:api:type:ProductVariant) could be found.
     * For [AttributeNumberType](ctp:api:type:AttributeNumberType) Attributes, numeric values are returned as decimals, for example `1.0` instead of `1`.
     */
    public mixed $term;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            'productCount' => is_int($value) ? $this->productCount = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
