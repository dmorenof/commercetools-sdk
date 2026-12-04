<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetStatsExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'stats',
    ];

    public \CommercetoolsSDK\DTOs\Product\SearchFacetStatsValue $stats;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'stats' => $value instanceof \stdClass ? $this->stats = new \CommercetoolsSDK\DTOs\Product\SearchFacetStatsValue($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
