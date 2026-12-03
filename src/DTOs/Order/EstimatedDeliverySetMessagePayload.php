<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class EstimatedDeliverySetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\EstimatedDelivery $estimatedDelivery;
    /**
     * `key` of the [Shipping](ctp:api:type:Shipping) that was updated. Only present for Orders with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'estimatedDelivery' => $value instanceof \stdClass ? $this->estimatedDelivery = new \CommercetoolsSDK\DTOs\EstimatedDelivery($value) : parent::assignMember($name, $value),
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
