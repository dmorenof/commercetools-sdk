<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class ScheduleSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'oldRecurrencePolicySchedule',
        'recurrencePolicySchedule',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\RecurrencePolicy\Schedule $oldRecurrencePolicySchedule;
    public \CommercetoolsSDK\DTOs\RecurrencePolicy\Schedule $recurrencePolicySchedule;
}
