<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class ActiveChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'active',
        'oldActive',
        'type',
    ];

    /**
     * Value of the `active` field of the StandalonePrice after the [Change Active](ctp:api:type:StandalonePriceChangeActiveAction) update action.
     */
    public bool $active;
    /**
     * Value of the `active` field of the StandalonePrice before the [Change Active](ctp:api:type:StandalonePriceChangeActiveAction) update action.
     */
    public bool $oldActive;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'active' => is_bool($value) ? $this->active = $value : parent::assignMember($name, $value),
            'oldActive' => is_bool($value) ? $this->oldActive = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
