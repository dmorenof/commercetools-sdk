<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class RecurringOrderFailureError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'details',
    ];

    /**
     * Details about the error's cause and the entities involved.
     */
    public mixed $details;
}
