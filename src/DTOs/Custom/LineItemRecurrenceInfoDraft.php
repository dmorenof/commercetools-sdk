<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

/**
 * Information about recurring orders and frequencies.
 */
final class LineItemRecurrenceInfoDraft extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'recurrencePolicy',
    ];

    public \CommercetoolsSDK\DTOs\RecurrencePolicy\ResourceIdentifier $recurrencePolicy;
}
