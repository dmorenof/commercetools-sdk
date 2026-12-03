<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class RenegotiationRequestedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
