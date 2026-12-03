<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class StateChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'oldQuoteState',
        'quoteState',
        'type',
    ];

    public \CommercetoolsSDK\Enums\Quote\State $oldQuoteState;
    public \CommercetoolsSDK\Enums\Quote\State $quoteState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldQuoteState' => is_string($value) ? $this->oldQuoteState = \CommercetoolsSDK\Enums\Quote\State::from($value) : parent::assignMember($name, $value),
            'quoteState' => is_string($value) ? $this->quoteState = \CommercetoolsSDK\Enums\Quote\State::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
