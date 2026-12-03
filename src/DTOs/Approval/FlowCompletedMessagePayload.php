<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class FlowCompletedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'order',
        'status',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Order\Reference $order;
    public \CommercetoolsSDK\Enums\Approval\FlowStatus $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\Approval\FlowStatus::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
