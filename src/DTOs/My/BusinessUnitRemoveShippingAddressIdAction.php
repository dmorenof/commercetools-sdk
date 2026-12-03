<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class BusinessUnitRemoveShippingAddressIdAction extends \CommercetoolsSDK\DTOs\My\BusinessUnitUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * ID of the shipping address to be removed. Either `addressId` or `addressKey` is required.
     */
    public string $addressId;
    /**
     * Key of the shipping address to be removed. Either `addressId` or `addressKey` is required.
     */
    public string $addressKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addressId' => is_string($value) ? $this->addressId = $value : parent::assignMember($name, $value),
            'addressKey' => is_string($value) ? $this->addressKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
