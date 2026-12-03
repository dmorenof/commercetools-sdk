<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class BusinessUnitSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $businessUnit;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $oldBusinessUnit;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'businessUnit' => $value instanceof \stdClass ? $this->businessUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'oldBusinessUnit' => $value instanceof \stdClass ? $this->oldBusinessUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
