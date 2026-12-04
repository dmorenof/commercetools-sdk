<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discounted;

final class LineItemPortion extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'discount',
        'discountedAmount',
    ];

    public \CommercetoolsSDK\DTOs\Reference $discount;
    public \CommercetoolsSDK\DTOs\TypedMoney $discountedAmount;
}
