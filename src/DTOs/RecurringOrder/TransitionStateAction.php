<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class TransitionStateAction extends \CommercetoolsSDK\DTOs\RecurringOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'state',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Whether to turn off validation.
     */
    public bool $force;
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'force' => is_bool($value) ? $this->force = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
