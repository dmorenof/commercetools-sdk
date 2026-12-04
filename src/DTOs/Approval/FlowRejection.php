<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class FlowRejection extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'rejectedAt',
        'rejecter',
    ];

    /**
     * The reason for the rejection of the [Approval Flow](ctp:api:type:ApprovalFlow).
     */
    public string $reason;
    /**
     * Date and time (UTC) the [Approval Flow](ctp:api:type:ApprovalFlow) was rejected.
     * Format: date-time
     */
    public string $rejectedAt;
    public \CommercetoolsSDK\DTOs\Associate $rejecter;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reason' => is_string($value) ? $this->reason = $value : parent::assignMember($name, $value),
            'rejectedAt' => is_string($value) ? $this->rejectedAt = $value : parent::assignMember($name, $value),
            'rejecter' => $value instanceof \stdClass ? $this->rejecter = new \CommercetoolsSDK\DTOs\Associate($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
