<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class BuyerAssignableChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'buyerAssignable',
        'type',
    ];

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
