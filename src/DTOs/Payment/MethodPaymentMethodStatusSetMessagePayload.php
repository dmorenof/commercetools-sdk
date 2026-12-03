<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodPaymentMethodStatusSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\Enums\Payment\MethodStatus $oldStatus;
    public \CommercetoolsSDK\Enums\Payment\MethodStatus $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldStatus' => is_string($value) ? $this->oldStatus = \CommercetoolsSDK\Enums\Payment\MethodStatus::from($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\Payment\MethodStatus::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
