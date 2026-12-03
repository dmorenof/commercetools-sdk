<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShoppingList;

final class SetAnonymousIdAction extends \CommercetoolsSDK\DTOs\ShoppingList\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. If omitted, any existing value is removed.
     */
    public string $anonymousId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
