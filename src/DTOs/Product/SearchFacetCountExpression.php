<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetCountExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'count',
    ];

    public \CommercetoolsSDK\DTOs\Product\SearchFacetCountValue $count;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'count' => $value instanceof \stdClass ? $this->count = new \CommercetoolsSDK\DTOs\Product\SearchFacetCountValue($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
