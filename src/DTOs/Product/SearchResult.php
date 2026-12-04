<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchResult extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
    ];

    /**
     * `id` of the [Product](ctp:api:type:Product) that matches the search query.
     */
    public string $id;
    public \CommercetoolsSDK\DTOs\Product\SearchMatchingVariants $matchingVariants;
    public \CommercetoolsSDK\DTOs\Product\Projection $productProjection;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'matchingVariants' => $value instanceof \stdClass ? $this->matchingVariants = new \CommercetoolsSDK\DTOs\Product\SearchMatchingVariants($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
