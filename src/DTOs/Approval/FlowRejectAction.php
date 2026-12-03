<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class FlowRejectAction extends \CommercetoolsSDK\DTOs\Approval\FlowUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * The reason for the rejection of the [Approval Flow](ctp:api:type:ApprovalFlow).
     */
    public string $reason;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reason' => is_string($value) ? $this->reason = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
