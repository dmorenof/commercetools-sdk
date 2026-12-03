<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discounted;

final class Price extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'discount',
        'value',
    ];

    public \CommercetoolsSDK\DTOs\Product\DiscountReference $discount;
    public \CommercetoolsSDK\DTOs\TypedMoney $value;
}
