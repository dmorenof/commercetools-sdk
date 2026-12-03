<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class ValidFromSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * Value of [StandalonePrice](ctp:api:type:StandalonePrice) `validFrom` before the [Set Valid From](ctp:api:type:StandalonePriceSetValidFromAction) update action.
     * Format: date-time
     */
    public string $previousValidFrom;
    /**
     * Value of [StandalonePrice](ctp:api:type:StandalonePrice) `validFrom` after the [Set Valid From](ctp:api:type:StandalonePriceSetValidFromAction) update action.
     * Format: date-time
     */
    public string $validFrom;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'previousValidFrom' => is_string($value) ? $this->previousValidFrom = $value : parent::assignMember($name, $value),
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
