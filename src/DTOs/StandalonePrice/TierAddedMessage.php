<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class TierAddedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'tier',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Price\Tier $tier;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tier' => $value instanceof \stdClass ? $this->tier = new \CommercetoolsSDK\DTOs\Price\Tier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
