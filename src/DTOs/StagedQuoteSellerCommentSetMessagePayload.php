<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StagedQuoteSellerCommentSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'sellerComment',
        'type',
    ];

    /**
     * `sellerComment` on the [StagedQuote](ctp:api:type:StagedQuote) after a successful [Set Seller Comment](ctp:api:type:StagedQuoteSetSellerCommentAction) update action.
     */
    public string $sellerComment;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'sellerComment' => is_string($value) ? $this->sellerComment = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
