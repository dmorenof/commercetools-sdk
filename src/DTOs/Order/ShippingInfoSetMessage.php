<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class ShippingInfoSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\ShippingInfo $oldShippingInfo;
    public \CommercetoolsSDK\DTOs\ShippingInfo $shippingInfo;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldShippingInfo' => $value instanceof \stdClass ? $this->oldShippingInfo = new \CommercetoolsSDK\DTOs\ShippingInfo($value) : parent::assignMember($name, $value),
            'shippingInfo' => $value instanceof \stdClass ? $this->shippingInfo = new \CommercetoolsSDK\DTOs\ShippingInfo($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
