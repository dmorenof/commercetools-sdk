<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\State;

final class ChangeInitialAction extends \CommercetoolsSDK\DTOs\State\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'initial',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Whether to define the State as the initial State in a state machine and make it the first step in a workflow.
     *
     * If the new value is the same as the current value, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public bool $initial;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'initial' => is_bool($value) ? $this->initial = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
