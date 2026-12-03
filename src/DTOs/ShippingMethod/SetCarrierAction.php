<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShippingMethod;

final class SetCarrierAction extends \CommercetoolsSDK\DTOs\ShippingMethod\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Name of the carrier that delivers the parcel, for example `DHL`. If `carrier` is absent or `null`, it is removed if it exists.
     */
    public string $carrier;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'carrier' => is_string($value) ? $this->carrier = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
