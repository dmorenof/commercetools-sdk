<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StagedQuoteSetSellerCommentAction extends \CommercetoolsSDK\DTOs\StagedQuoteUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * If `sellerComment` is absent or `null`, this field will be removed if it exists.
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
