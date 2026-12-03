<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class TierRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'removedTier',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Price\Tier $removedTier;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'removedTier' => $value instanceof \stdClass ? $this->removedTier = new \CommercetoolsSDK\DTOs\Price\Tier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
