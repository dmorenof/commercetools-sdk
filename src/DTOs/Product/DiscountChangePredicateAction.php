<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class DiscountChangePredicateAction extends \CommercetoolsSDK\DTOs\Product\DiscountUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'predicate',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. Must be a valid [ProductDiscount predicate](/api/projects/predicates#productdiscount-predicates).
     */
    public string $predicate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'predicate' => is_string($value) ? $this->predicate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
