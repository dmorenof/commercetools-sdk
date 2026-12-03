<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class AssociateRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'associate',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Associate $associate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'associate' => $value instanceof \stdClass ? $this->associate = new \CommercetoolsSDK\DTOs\Associate($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
