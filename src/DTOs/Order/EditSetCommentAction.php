<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class EditSetCommentAction extends \CommercetoolsSDK\DTOs\Order\EditUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * If omitted, any existing value is removed.
     */
    public string $comment;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'comment' => is_string($value) ? $this->comment = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
