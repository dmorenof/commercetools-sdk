<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class ParentChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $newParentUnit;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $oldParentUnit;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'newParentUnit' => $value instanceof \stdClass ? $this->newParentUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'oldParentUnit' => $value instanceof \stdClass ? $this->oldParentUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
