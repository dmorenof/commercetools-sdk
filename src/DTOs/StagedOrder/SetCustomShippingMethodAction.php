<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetCustomShippingMethodAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'shippingMethodName',
        'shippingRate',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\External\TaxRateDraft $externalTaxRate;
    /**
     * Name of the custom Shipping Method.
     */
    public string $shippingMethodName;
    public \CommercetoolsSDK\DTOs\ShippingRateDraft $shippingRate;
    public \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier $taxCategory;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'externalTaxRate' => $value instanceof \stdClass ? $this->externalTaxRate = new \CommercetoolsSDK\DTOs\External\TaxRateDraft($value) : parent::assignMember($name, $value),
            'shippingMethodName' => is_string($value) ? $this->shippingMethodName = $value : parent::assignMember($name, $value),
            'shippingRate' => $value instanceof \stdClass ? $this->shippingRate = new \CommercetoolsSDK\DTOs\ShippingRateDraft($value) : parent::assignMember($name, $value),
            'taxCategory' => $value instanceof \stdClass ? $this->taxCategory = new \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
