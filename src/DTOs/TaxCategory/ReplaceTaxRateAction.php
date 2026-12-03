<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\TaxCategory;

final class ReplaceTaxRateAction extends \CommercetoolsSDK\DTOs\TaxCategory\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'taxRate',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\TaxRateDraft $taxRate;
    /**
     * ID of the TaxRate to replace.
     * Either `taxRateId` or `taxRateKey` must be provided.
     *
     * If the referenced TaxRate does not exist within the TaxCategory, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public string $taxRateId;
    /**
     * Key of the TaxRate to replace.
     * Either `taxRateId` or `taxRateKey` must be provided.
     *
     * If the referenced TaxRate does not exist within the TaxCategory, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public string $taxRateKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'taxRate' => $value instanceof \stdClass ? $this->taxRate = new \CommercetoolsSDK\DTOs\TaxRateDraft($value) : parent::assignMember($name, $value),
            'taxRateId' => is_string($value) ? $this->taxRateId = $value : parent::assignMember($name, $value),
            'taxRateKey' => is_string($value) ? $this->taxRateKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
