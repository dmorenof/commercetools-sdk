<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class SetStateAction extends \CommercetoolsSDK\DTOs\RecurringOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'recurringOrderState',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\RecurringOrder\StateDraft $recurringOrderState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'recurringOrderState' => $value instanceof \stdClass ? $this->recurringOrderState = new \CommercetoolsSDK\DTOs\RecurringOrder\StateDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
