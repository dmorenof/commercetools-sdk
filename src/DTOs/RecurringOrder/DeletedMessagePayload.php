<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class DeletedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'recurringOrder',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\RecurringOrder $recurringOrder;
}
