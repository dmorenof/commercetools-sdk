<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class FlowApprovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'associate',
        'order',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Customer\Reference $associate;
    public \CommercetoolsSDK\DTOs\Order\Reference $order;
}
