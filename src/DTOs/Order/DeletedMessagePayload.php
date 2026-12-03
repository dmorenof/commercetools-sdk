<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class DeletedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'order',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Order $order;
}
