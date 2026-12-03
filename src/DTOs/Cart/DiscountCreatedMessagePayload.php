<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountCreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'cartDiscount',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Cart\Discount $cartDiscount;
}
