<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodInfoDraft extends \SDKGenerator\Runtime\DTO
{
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Account or instance of the payment interface when multiple accounts are used (per interface).
     */
    public string $interfaceAccount;
    /**
     * Payment method to use—for example, a credit card or direct debit.
     */
    public string $method;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Payment service that processes the Payment—for example, a PSP.
     * The combination of `paymentInterface` and the `interfaceId` of a Payment must be unique.
     *
     * The value cannot be modified after it is set.
     */
    public string $paymentInterface;
    public \CommercetoolsSDK\DTOs\Payment\MethodToken $token;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'interfaceAccount' => is_string($value) ? $this->interfaceAccount = $value : parent::assignMember($name, $value),
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'paymentInterface' => is_string($value) ? $this->paymentInterface = $value : parent::assignMember($name, $value),
            'token' => $value instanceof \stdClass ? $this->token = new \CommercetoolsSDK\DTOs\Payment\MethodToken($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
