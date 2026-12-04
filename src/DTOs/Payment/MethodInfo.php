<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

/**
 * Represents a snapshot of the PaymentMethod data used for a Payment.
 */
final class MethodInfo extends \SDKGenerator\Runtime\DTO
{
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Account or instance of the payment interface when multiple accounts are used (per interface).
     */
    public string $interfaceAccount;
    /**
     * Payment method used—for example, a credit card or direct debit.
     */
    public string $method;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Payment service that processes the Payment—for example, a PSP.
     * The combination of `paymentInterface` and the `interfaceId` of a Payment is unique.
     */
    public string $paymentInterface;
    public \CommercetoolsSDK\DTOs\Payment\MethodToken $token;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'interfaceAccount' => is_string($value) ? $this->interfaceAccount = $value : parent::assignMember($name, $value),
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'paymentInterface' => is_string($value) ? $this->paymentInterface = $value : parent::assignMember($name, $value),
            'token' => $value instanceof \stdClass ? $this->token = new \CommercetoolsSDK\DTOs\Payment\MethodToken($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
