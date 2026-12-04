<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetDistinctExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'distinct',
    ];

    public \CommercetoolsSDK\DTOs\Product\SearchFacetDistinctValue $distinct;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'distinct' => $value instanceof \stdClass ? $this->distinct = new \CommercetoolsSDK\DTOs\Product\SearchFacetDistinctValue($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
