<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\TaxCategory;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'TaxCategoryAddTaxRateAction' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\AddTaxRateAction',
        'TaxCategoryChangeNameAction' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\ChangeNameAction',
        'TaxCategoryRemoveTaxRateAction' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\RemoveTaxRateAction',
        'TaxCategoryReplaceTaxRateAction' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\ReplaceTaxRateAction',
        'TaxCategorySetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\SetDescriptionAction',
        'TaxCategorySetKeyAction' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\SetKeyAction',
        'addTaxRate' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\AddTaxRateAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\ChangeNameAction',
        'removeTaxRate' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\RemoveTaxRateAction',
        'replaceTaxRate' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\ReplaceTaxRateAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\SetDescriptionAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\TaxCategory\\SetKeyAction',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public string $action;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'action' => is_string($value) ? $this->action = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
