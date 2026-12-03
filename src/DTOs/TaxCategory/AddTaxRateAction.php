<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\TaxCategory;

final class AddTaxRateAction extends \CommercetoolsSDK\DTOs\TaxCategory\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'taxRate',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\TaxRateDraft $taxRate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'taxRate' => $value instanceof \stdClass ? $this->taxRate = new \CommercetoolsSDK\DTOs\TaxRateDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
