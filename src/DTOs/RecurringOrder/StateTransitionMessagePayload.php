<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class StateTransitionMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'force',
        'state',
        'type',
    ];

    /**
     * Whether [State](ctp:api:type:State) transition validations were turned off during the [Transition State](ctp:api:type:RecurringOrderTransitionStateAction) update action.
     */
    public bool $force;
    public \CommercetoolsSDK\DTOs\State\Reference $oldState;
    public \CommercetoolsSDK\DTOs\State\Reference $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'force' => is_bool($value) ? $this->force = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
