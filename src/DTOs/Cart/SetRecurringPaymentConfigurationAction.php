<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetRecurringPaymentConfigurationAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public \CommercetoolsSDK\DTOs\RecurringPaymentConfigurationDraft $recurringPaymentConfiguration;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'recurringPaymentConfiguration' => $value instanceof \stdClass ? $this->recurringPaymentConfiguration = new \CommercetoolsSDK\DTOs\RecurringPaymentConfigurationDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
