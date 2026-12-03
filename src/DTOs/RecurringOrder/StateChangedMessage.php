<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class StateChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'state',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\RecurringOrder\State $oldState;
    public \CommercetoolsSDK\Enums\RecurringOrder\State $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldState' => is_string($value) ? $this->oldState = \CommercetoolsSDK\Enums\RecurringOrder\State::from($value) : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = \CommercetoolsSDK\Enums\RecurringOrder\State::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
