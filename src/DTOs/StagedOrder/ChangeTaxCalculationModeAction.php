<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class ChangeTaxCalculationModeAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'taxCalculationMode',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\TaxCalculationMode $taxCalculationMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'taxCalculationMode' => is_string($value) ? $this->taxCalculationMode = \CommercetoolsSDK\Enums\TaxCalculationMode::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
