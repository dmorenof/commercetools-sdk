<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetCountValue extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    public \CommercetoolsSDK\DTOs\Search\Query $filter;
    /**
     * Specify whether to count Products (`products`) or Product Variants (`variants`).
     */
    public \CommercetoolsSDK\Enums\Product\SearchFacetCountValue\LevelEnum $level;
    /**
     * Name of the count facet to appear in the [ProductSearchFacetResultCount](ctp:api:type:ProductSearchFacetResultCount).
     */
    public string $name;
    /**
     * Whether the facet must consider only the Products resulting from the search (`query`) or all the Products (`all`).
     */
    public \CommercetoolsSDK\Enums\Product\SearchFacetCountValue\ScopeEnum $scope;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'level' => is_string($value) ? $this->level = \CommercetoolsSDK\Enums\Product\SearchFacetCountValue\LevelEnum::from($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'scope' => is_string($value) ? $this->scope = \CommercetoolsSDK\Enums\Product\SearchFacetCountValue\ScopeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
