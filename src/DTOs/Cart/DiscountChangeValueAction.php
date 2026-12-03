<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountChangeValueAction extends \CommercetoolsSDK\DTOs\Cart\DiscountUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'value',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Cart\DiscountValueDraft $value;
}
