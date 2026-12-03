<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class NameSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'name',
        'type',
    ];

    /**
     * Updated name of the [AssociateRole](ctp:api:type:AssociateRole).
     */
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
