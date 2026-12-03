<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class AddressCustomTypeSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customFields',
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

    /**
     * `id` of the [Address](ctp:api:type:Address) on which the Custom Field was set.
     */
    public string $addressId;
    public \CommercetoolsSDK\DTOs\Custom\Fields $customFields;
    /**
     * `id` of the previous [Custom Type](ctp:api:type:Type). Absent if there was no previous Custom Type present.
     */
    public string $previousTypeId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addressId' => is_string($value) ? $this->addressId = $value : parent::assignMember($name, $value),
            'customFields' => $value instanceof \stdClass ? $this->customFields = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'previousTypeId' => is_string($value) ? $this->previousTypeId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
