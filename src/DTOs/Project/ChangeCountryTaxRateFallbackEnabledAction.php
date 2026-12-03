<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class ChangeCountryTaxRateFallbackEnabledAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'countryTaxRateFallbackEnabled',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * When `true`, country _- no state_ Tax Rate is used as fallback. See [CartsConfiguration](ctp:api:type:CartsConfiguration).
     */
    public bool $countryTaxRateFallbackEnabled;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'countryTaxRateFallbackEnabled' => is_bool($value) ? $this->countryTaxRateFallbackEnabled = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
