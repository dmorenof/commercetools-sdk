<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetRecurringPaymentStrategyAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'paymentStrategy',
    ];

    public \CommercetoolsSDK\Enums\Payment\Strategy $paymentStrategy;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'paymentStrategy' => is_string($value) ? $this->paymentStrategy = \CommercetoolsSDK\Enums\Payment\Strategy::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
