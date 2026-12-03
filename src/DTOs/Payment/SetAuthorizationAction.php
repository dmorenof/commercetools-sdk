<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class SetAuthorizationAction extends \CommercetoolsSDK\DTOs\Payment\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Money $amount;
    /**
     * Format: date-time
     */
    public string $until;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'until' => is_string($value) ? $this->until = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
