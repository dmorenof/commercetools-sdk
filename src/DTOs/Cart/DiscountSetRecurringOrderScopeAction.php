<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountSetRecurringOrderScopeAction extends \CommercetoolsSDK\DTOs\Cart\DiscountUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'recurringOrderScope',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\RecurringOrder\ScopeDraft $recurringOrderScope;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'recurringOrderScope' => $value instanceof \stdClass ? $this->recurringOrderScope = new \CommercetoolsSDK\DTOs\RecurringOrder\ScopeDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
