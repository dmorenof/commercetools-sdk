<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class StagedChangesRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'stagedChanges',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\StagedStandalonePrice $stagedChanges;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'stagedChanges' => $value instanceof \stdClass ? $this->stagedChanges = new \CommercetoolsSDK\DTOs\StagedStandalonePrice($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
