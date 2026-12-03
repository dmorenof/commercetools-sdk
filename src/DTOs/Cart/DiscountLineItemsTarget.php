<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountLineItemsTarget extends \CommercetoolsSDK\DTOs\Cart\DiscountTarget
{
    public const array REQUIRED_FIELDS = [
        'predicate',
        'type',
    ];

    /**
     * Valid [LineItem target predicate](/api/projects/predicates#lineitem-field-identifiers).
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
