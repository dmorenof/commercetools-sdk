<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class EditAppliedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'edit',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'result',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Order\Edit $edit;
    public \CommercetoolsSDK\DTOs\Order\EditApplied $result;
}
