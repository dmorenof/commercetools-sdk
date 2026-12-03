<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class InteractionAddedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'interaction',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Custom\Fields $interaction;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interaction' => $value instanceof \stdClass ? $this->interaction = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
