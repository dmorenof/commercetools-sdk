<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class ExternalIdSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The identifier that was set.
     */
    public string $externalId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'externalId' => is_string($value) ? $this->externalId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
