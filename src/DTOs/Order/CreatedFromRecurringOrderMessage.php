<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class CreatedFromRecurringOrderMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'order',
        'recurringOrderRef',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Order $order;
    public \CommercetoolsSDK\DTOs\RecurringOrder\Reference $recurringOrderRef;
}
