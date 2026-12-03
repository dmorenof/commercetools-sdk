<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class ScheduleSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'oldRecurrencePolicySchedule',
        'recurrencePolicySchedule',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\RecurrencePolicy\Schedule $oldRecurrencePolicySchedule;
    public \CommercetoolsSDK\DTOs\RecurrencePolicy\Schedule $recurrencePolicySchedule;
}
