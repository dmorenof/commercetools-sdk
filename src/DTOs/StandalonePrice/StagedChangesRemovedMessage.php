<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class StagedChangesRemovedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'stagedChanges',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\StagedStandalonePrice $stagedChanges;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'stagedChanges' => $value instanceof \stdClass ? $this->stagedChanges = new \CommercetoolsSDK\DTOs\StagedStandalonePrice($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
