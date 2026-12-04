<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Generic type holding specific ShippingRateInputDraft types.
 */
class ShippingRateInputDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'Classification' => 'CommercetoolsSDK\\DTOs\\ClassificationShippingRateInputDraft',
        'ClassificationShippingRateInputDraft' => 'CommercetoolsSDK\\DTOs\\ClassificationShippingRateInputDraft',
        'Score' => 'CommercetoolsSDK\\DTOs\\ScoreShippingRateInputDraft',
        'ScoreShippingRateInputDraft' => 'CommercetoolsSDK\\DTOs\\ScoreShippingRateInputDraft',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
