<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * The `data` payload of all payment related event messages.
 */
final class CheckoutMessagePaymentsPayloadBaseData extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'payment',
        'projectKey',
        'transactionId',
    ];

    public \CommercetoolsSDK\DTOs\Cart\Reference $cart;
    public \CommercetoolsSDK\DTOs\Order\Reference $order;
    public \CommercetoolsSDK\DTOs\Payment\Reference $payment;
    /**
     * `key` of the [Project](ctp:api:type:Project) where the payment was made.
     */
    public string $projectKey;
    /**
     * `id` of the [Transaction](ctp:api:type:Transaction).
     */
    public string $transactionId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'projectKey' => is_string($value) ? $this->projectKey = $value : parent::assignMember($name, $value),
            'transactionId' => is_string($value) ? $this->transactionId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
