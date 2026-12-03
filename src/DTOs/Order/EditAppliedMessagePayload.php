<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class EditAppliedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'edit',
        'result',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Order\Edit $edit;
    public \CommercetoolsSDK\DTOs\Order\EditApplied $result;
}
