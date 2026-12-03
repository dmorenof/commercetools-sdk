<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class VariantSelectionIncludeAllExcept extends \CommercetoolsSDK\DTOs\Product\VariantSelection
{
    public const array REQUIRED_FIELDS = [
        'skus',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Non-empty array of SKUs representing Product Variants to be excluded from the Product Selection.
     */
    public \CommercetoolsSDK\Collections\StringCollection $skus;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'skus' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->skus = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
