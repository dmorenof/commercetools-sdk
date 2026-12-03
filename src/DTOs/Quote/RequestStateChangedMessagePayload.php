<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class RequestStateChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'oldQuoteRequestState',
        'quoteRequestState',
        'type',
    ];

    public \CommercetoolsSDK\Enums\Quote\RequestState $oldQuoteRequestState;
    public \CommercetoolsSDK\Enums\Quote\RequestState $quoteRequestState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldQuoteRequestState' => is_string($value) ? $this->oldQuoteRequestState = \CommercetoolsSDK\Enums\Quote\RequestState::from($value) : parent::assignMember($name, $value),
            'quoteRequestState' => is_string($value) ? $this->quoteRequestState = \CommercetoolsSDK\Enums\Quote\RequestState::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
