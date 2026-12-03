<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class CreatedFromRecurringOrderMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'order',
        'recurringOrderRef',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Order $order;
    public \CommercetoolsSDK\DTOs\RecurringOrder\Reference $recurringOrderRef;
}
