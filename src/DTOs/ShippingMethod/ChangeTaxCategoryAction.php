<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShippingMethod;

final class ChangeTaxCategoryAction extends \CommercetoolsSDK\DTOs\ShippingMethod\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'taxCategory',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier $taxCategory;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'taxCategory' => $value instanceof \stdClass ? $this->taxCategory = new \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
