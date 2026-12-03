<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class AddressCustomFieldRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'name',
        'type',
    ];

    /**
     * `id` of the [Address](ctp:api:type:Address) from which the Custom Field was removed.
     */
    public string $addressId;
    /**
     * Name of the Custom Field that was removed.
     */
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addressId' => is_string($value) ? $this->addressId = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
