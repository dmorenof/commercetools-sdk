<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodSetPaymentInterfaceAction extends \CommercetoolsSDK\DTOs\Payment\MethodUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New payment service that processes the Payment—for example, a PSP.
     * If omitted, any existing value is removed.
     */
    public string $paymentInterface;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'paymentInterface' => is_string($value) ? $this->paymentInterface = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
