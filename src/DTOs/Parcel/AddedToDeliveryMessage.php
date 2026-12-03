<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Parcel;

final class AddedToDeliveryMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'delivery',
        'id',
        'lastModifiedAt',
        'parcel',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Delivery $delivery;
    public \CommercetoolsSDK\DTOs\Parcel $parcel;
    /**
     * User-defined unique identifier of the Shipping Method in a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'delivery' => $value instanceof \stdClass ? $this->delivery = new \CommercetoolsSDK\DTOs\Delivery($value) : parent::assignMember($name, $value),
            'parcel' => $value instanceof \stdClass ? $this->parcel = new \CommercetoolsSDK\DTOs\Parcel($value) : parent::assignMember($name, $value),
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
