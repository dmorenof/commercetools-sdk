<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class BusinessUnitSetAddressCustomTypeAction extends \CommercetoolsSDK\DTOs\My\BusinessUnitUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'addressId',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * ID of the `address` to be extended.
     */
    public string $addressId;
    public \CommercetoolsSDK\DTOs\Field\Container $fields;
    public \CommercetoolsSDK\DTOs\Type\ResourceIdentifier $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addressId' => is_string($value) ? $this->addressId = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \CommercetoolsSDK\DTOs\Type\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
