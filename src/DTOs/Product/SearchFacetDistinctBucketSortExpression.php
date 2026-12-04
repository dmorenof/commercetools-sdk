<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetDistinctBucketSortExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'by',
        'order',
    ];

    public \CommercetoolsSDK\Enums\Product\SearchFacetDistinctBucketSortBy $by;
    public \CommercetoolsSDK\Enums\Search\SortOrder $order;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'by' => is_string($value) ? $this->by = \CommercetoolsSDK\Enums\Product\SearchFacetDistinctBucketSortBy::from($value) : parent::assignMember($name, $value),
            'order' => is_string($value) ? $this->order = \CommercetoolsSDK\Enums\Search\SortOrder::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
