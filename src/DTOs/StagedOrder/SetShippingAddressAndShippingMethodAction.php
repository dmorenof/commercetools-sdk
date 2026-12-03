<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetShippingAddressAndShippingMethodAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'address',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Base\Address $address;
    public \CommercetoolsSDK\DTOs\External\TaxRateDraft $externalTaxRate;
    public \CommercetoolsSDK\DTOs\ShippingMethod\ResourceIdentifier $shippingMethod;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address' => $value instanceof \stdClass ? $this->address = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'externalTaxRate' => $value instanceof \stdClass ? $this->externalTaxRate = new \CommercetoolsSDK\DTOs\External\TaxRateDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
