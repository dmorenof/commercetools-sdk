<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class CustomerSetDefaultShippingAddressAction extends \CommercetoolsSDK\DTOs\My\CustomerUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `id` of the [Address](ctp:api:type:Address) to become the default shipping address.
     */
    public string $addressId;
    /**
     * `key` of the [Address](ctp:api:type:Address) to become the default shipping address.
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
