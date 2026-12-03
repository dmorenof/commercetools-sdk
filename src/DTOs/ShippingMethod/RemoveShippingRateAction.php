<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShippingMethod;

final class RemoveShippingRateAction extends \CommercetoolsSDK\DTOs\ShippingMethod\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'shippingRate',
        'zone',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\ShippingRateDraft $shippingRate;
    public \CommercetoolsSDK\DTOs\Zone\ResourceIdentifier $zone;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shippingRate' => $value instanceof \stdClass ? $this->shippingRate = new \CommercetoolsSDK\DTOs\ShippingRateDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
