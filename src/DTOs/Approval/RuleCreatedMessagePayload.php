<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class RuleCreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'approvalRule',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Approval\Rule $approvalRule;
}
