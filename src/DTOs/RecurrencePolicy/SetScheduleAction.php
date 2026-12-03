<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurrencePolicy;

final class SetScheduleAction extends \CommercetoolsSDK\DTOs\RecurrencePolicy\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'schedule',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\RecurrencePolicy\ScheduleDraft $schedule;
}
