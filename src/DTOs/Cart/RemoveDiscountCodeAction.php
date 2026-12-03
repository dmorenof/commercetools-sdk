<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class RemoveDiscountCodeAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'discountCode',
    ];

    public \CommercetoolsSDK\DTOs\Discount\CodeReference $discountCode;
}
