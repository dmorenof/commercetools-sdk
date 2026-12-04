<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

class DiscountValue extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'CartDiscountValueAbsolute' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueAbsolute',
        'CartDiscountValueFixed' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueFixed',
        'CartDiscountValueGiftLineItem' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueGiftLineItem',
        'CartDiscountValueRelative' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueRelative',
        'absolute' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueAbsolute',
        'fixed' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueFixed',
        'giftLineItem' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueGiftLineItem',
        'relative' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueRelative',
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
