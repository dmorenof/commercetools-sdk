<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetRangesExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ranges',
    ];

    public \CommercetoolsSDK\DTOs\Product\SearchFacetRangesValue $ranges;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ranges' => $value instanceof \stdClass ? $this->ranges = new \CommercetoolsSDK\DTOs\Product\SearchFacetRangesValue($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
