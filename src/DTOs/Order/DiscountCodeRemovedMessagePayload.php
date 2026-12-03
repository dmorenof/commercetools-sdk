<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class DiscountCodeRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'discountCode',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Discount\CodeReference $discountCode;
}
