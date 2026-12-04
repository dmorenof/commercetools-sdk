<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class CatalogData extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'current',
        'hasStagedChanges',
        'published',
        'staged',
    ];

    public \CommercetoolsSDK\DTOs\Product\Data $current;
    /**
     * Whether the `staged` data is different from the `current` data.
     */
    public bool $hasStagedChanges;
    /**
     * Whether the `current` representation of the Product is retrievable in the [Product Projection](/projects/productProjections) endpoints and indexed for [Product Search](/api/projects/product-search).
     */
    public bool $published;
    public \CommercetoolsSDK\DTOs\Product\Data $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'current' => $value instanceof \stdClass ? $this->current = new \CommercetoolsSDK\DTOs\Product\Data($value) : parent::assignMember($name, $value),
            'hasStagedChanges' => is_bool($value) ? $this->hasStagedChanges = $value : parent::assignMember($name, $value),
            'published' => is_bool($value) ? $this->published = $value : parent::assignMember($name, $value),
            'staged' => $value instanceof \stdClass ? $this->staged = new \CommercetoolsSDK\DTOs\Product\Data($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
