<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SetEstimatedDeliveryAction extends \CommercetoolsSDK\DTOs\Order\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\EstimatedDelivery $estimatedDelivery;
    /**
     * `key` of the [Shipping](ctp:api:type:Shipping) to update.
     * This is required and valid only for Orders with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     * An [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned if `shippingKey` is provided for Orders with `Single` ShippingMode, or omitted for Orders with `Multiple` ShippingMode.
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
