<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class TopLevelUnitSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'oldTopLevelUnit',
        'topLevelUnit',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $oldTopLevelUnit;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $topLevelUnit;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldTopLevelUnit' => $value instanceof \stdClass ? $this->oldTopLevelUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'topLevelUnit' => $value instanceof \stdClass ? $this->topLevelUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
