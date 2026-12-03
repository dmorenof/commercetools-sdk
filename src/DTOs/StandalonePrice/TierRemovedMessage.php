<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class TierRemovedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'removedTier',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Price\Tier $removedTier;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'removedTier' => $value instanceof \stdClass ? $this->removedTier = new \CommercetoolsSDK\DTOs\Price\Tier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
