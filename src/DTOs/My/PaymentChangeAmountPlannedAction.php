<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class PaymentChangeAmountPlannedAction extends \CommercetoolsSDK\DTOs\My\PaymentUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'amount',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Money $amount;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
