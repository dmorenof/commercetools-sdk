<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class InteractionAddedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'interaction',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Custom\Fields $interaction;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interaction' => $value instanceof \stdClass ? $this->interaction = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
