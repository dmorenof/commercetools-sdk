<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Rule;

final class Requester extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateRole',
    ];

    public \CommercetoolsSDK\DTOs\AssociateRole\KeyReference $associateRole;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'associateRole' => $value instanceof \stdClass ? $this->associateRole = new \CommercetoolsSDK\DTOs\AssociateRole\KeyReference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
