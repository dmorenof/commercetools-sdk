<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Delivery;

final class AddressSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'deliveryId',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Address $address;
    /**
     * Unique identifier of the [Delivery](ctp:api:type:Delivery).
     */
    public string $deliveryId;
    public \CommercetoolsSDK\DTOs\Address $oldAddress;
    /**
     * User-defined unique identifier of the Shipping Method in a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deliveryId' => is_string($value) ? $this->deliveryId = $value : parent::assignMember($name, $value),
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
