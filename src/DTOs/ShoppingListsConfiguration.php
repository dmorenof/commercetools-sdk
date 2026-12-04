<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ShoppingListsConfiguration extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'deleteDaysAfterLastModification',
    ];

    protected const array VALIDATION = [
        'deleteDaysAfterLastModification' => [
            'minimum' => 1,
            'maximum' => 365250,
        ],
    ];

    /**
     * Default value for the `deleteDaysAfterLastModification` parameter of the [ShoppingListDraft](ctp:api:type:ShoppingListDraft).
     * Format: int64
     */
    public int $deleteDaysAfterLastModification {
        set {
            $this->assigning('deleteDaysAfterLastModification', $value);
            $this->deleteDaysAfterLastModification = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deleteDaysAfterLastModification' => is_int($value) ? $this->deleteDaysAfterLastModification = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
