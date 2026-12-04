<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class InheritedAssociateRoleAssignment extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateRole',
        'source',
    ];

    public \CommercetoolsSDK\DTOs\AssociateRole\KeyReference $associateRole;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $source;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'associateRole' => $value instanceof \stdClass ? $this->associateRole = new \CommercetoolsSDK\DTOs\AssociateRole\KeyReference($value) : parent::assignMember($name, $value),
            'source' => $value instanceof \stdClass ? $this->source = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
