<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

class DiscountValueDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'CartDiscountValueAbsoluteDraft' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueAbsoluteDraft',
        'CartDiscountValueFixedDraft' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueFixedDraft',
        'CartDiscountValueGiftLineItemDraft' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueGiftLineItemDraft',
        'CartDiscountValueRelativeDraft' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueRelativeDraft',
        'absolute' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueAbsoluteDraft',
        'fixed' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueFixedDraft',
        'giftLineItem' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueGiftLineItemDraft',
        'relative' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountValueRelativeDraft',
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
