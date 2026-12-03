<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class UpdateItemShippingAddressAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'address',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Base\Address $address;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address' => $value instanceof \stdClass ? $this->address = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
