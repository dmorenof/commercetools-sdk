<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class FlowRejectedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'associate',
        'order',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Customer\Reference $associate;
    public \CommercetoolsSDK\DTOs\Order\Reference $order;
    /**
     * Description of the reason why the [Approval Flow](ctp:api:type:ApprovalFlow) was rejected.
     */
    public string $rejectionReason;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'rejectionReason' => is_string($value) ? $this->rejectionReason = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
