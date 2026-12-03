<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class SetShippingRateInputTypeAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\ShippingRateInputType $shippingRateInputType;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shippingRateInputType' => $value instanceof \stdClass ? $this->shippingRateInputType = new \CommercetoolsSDK\DTOs\ShippingRateInputType($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
