<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class FlowApproval extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'approvedAt',
        'approver',
    ];

    /**
     * Date and time (UTC) the [Approval Flow](ctp:api:type:ApprovalFlow) was approved.
     * Format: date-time
     */
    public string $approvedAt;
    public \CommercetoolsSDK\DTOs\Associate $approver;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'approvedAt' => is_string($value) ? $this->approvedAt = $value : parent::assignMember($name, $value),
            'approver' => $value instanceof \stdClass ? $this->approver = new \CommercetoolsSDK\DTOs\Associate($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
