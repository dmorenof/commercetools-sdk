<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class ChangeOrderHintAction extends \CommercetoolsSDK\DTOs\Category\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'orderHint',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. Must be a decimal value between 0 and 1. When sorted in ascending order, Categories with a lower `orderHint` appear before those with a higher value (for example, `0.05` before `0.07`).
     */
    public string $orderHint;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'orderHint' => is_string($value) ? $this->orderHint = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
