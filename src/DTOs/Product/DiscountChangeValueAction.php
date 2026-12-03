<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class DiscountChangeValueAction extends \CommercetoolsSDK\DTOs\Product\DiscountUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'value',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Product\DiscountValueDraft $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'value' => $value instanceof \stdClass ? $this->value = new \CommercetoolsSDK\DTOs\Product\DiscountValueDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
