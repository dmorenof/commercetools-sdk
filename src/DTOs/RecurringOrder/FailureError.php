<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class FailureError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'details',
        'message',
    ];

    /**
     * Details about the error's cause and the entities involved.
     */
    public mixed $details;
}
