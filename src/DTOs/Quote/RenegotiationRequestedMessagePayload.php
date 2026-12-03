<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class RenegotiationRequestedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * Message from the [Buyer](/api/quotes-overview#buyer) regarding the Quote renegotiation request.
     */
    public string $buyerComment;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'buyerComment' => is_string($value) ? $this->buyerComment = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
