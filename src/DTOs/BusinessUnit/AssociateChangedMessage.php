<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class AssociateChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'associate',
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Associate $associate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'associate' => $value instanceof \stdClass ? $this->associate = new \CommercetoolsSDK\DTOs\Associate($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
