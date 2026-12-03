<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class FlowCreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'approvalFlow',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Approval\Flow $approvalFlow;
}
