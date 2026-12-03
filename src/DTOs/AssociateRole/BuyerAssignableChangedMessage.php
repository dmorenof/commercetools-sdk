<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class BuyerAssignableChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'buyerAssignable',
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

    /**
     * The new value of the `buyerAssignable` field of the AssociateRole.
     */
    public bool $buyerAssignable;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'buyerAssignable' => is_bool($value) ? $this->buyerAssignable = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
