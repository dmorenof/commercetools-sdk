<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Shipping extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'shippingAddress',
        'shippingInfo',
        'shippingKey',
    ];

    public \CommercetoolsSDK\DTOs\Address $shippingAddress;
    public \CommercetoolsSDK\DTOs\Custom\Fields $shippingCustomFields;
    public \CommercetoolsSDK\DTOs\ShippingInfo $shippingInfo;
    /**
     * User-defined unique identifier of the Shipping in a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingKey;
    public \CommercetoolsSDK\DTOs\ShippingRateInput $shippingRateInput;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shippingCustomFields' => $value instanceof \stdClass ? $this->shippingCustomFields = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'shippingInfo' => $value instanceof \stdClass ? $this->shippingInfo = new \CommercetoolsSDK\DTOs\ShippingInfo($value) : parent::assignMember($name, $value),
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
