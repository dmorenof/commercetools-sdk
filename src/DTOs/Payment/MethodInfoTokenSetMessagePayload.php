<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodInfoTokenSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Payment\MethodToken $oldToken;
    public \CommercetoolsSDK\DTOs\Payment\MethodToken $token;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldToken' => $value instanceof \stdClass ? $this->oldToken = new \CommercetoolsSDK\DTOs\Payment\MethodToken($value) : parent::assignMember($name, $value),
            'token' => $value instanceof \stdClass ? $this->token = new \CommercetoolsSDK\DTOs\Payment\MethodToken($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
