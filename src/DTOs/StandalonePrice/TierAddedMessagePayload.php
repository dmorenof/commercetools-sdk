<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class TierAddedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'tier',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Price\Tier $tier;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tier' => $value instanceof \stdClass ? $this->tier = new \CommercetoolsSDK\DTOs\Price\Tier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
