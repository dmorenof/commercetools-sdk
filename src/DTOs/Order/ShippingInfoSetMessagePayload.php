<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class ShippingInfoSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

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
