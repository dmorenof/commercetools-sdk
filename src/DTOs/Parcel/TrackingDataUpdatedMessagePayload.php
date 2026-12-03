<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Parcel;

final class TrackingDataUpdatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'deliveryId',
        'parcelId',
        'type',
    ];

    /**
     * Unique identifier of the [Delivery](ctp:api:type:Delivery).
     */
    public string $deliveryId;
    /**
     * Unique identifier of the [Parcel](ctp:api:type:Parcel).
     */
    public string $parcelId;
    /**
     * User-defined unique identifier of the Shipping Method in a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingKey;
    public \CommercetoolsSDK\DTOs\TrackingData $trackingData;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deliveryId' => is_string($value) ? $this->deliveryId = $value : parent::assignMember($name, $value),
            'parcelId' => is_string($value) ? $this->parcelId = $value : parent::assignMember($name, $value),
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            'trackingData' => $value instanceof \stdClass ? $this->trackingData = new \CommercetoolsSDK\DTOs\TrackingData($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
