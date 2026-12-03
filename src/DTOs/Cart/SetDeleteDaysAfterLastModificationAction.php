<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetDeleteDaysAfterLastModificationAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'deleteDaysAfterLastModification' => [
            'minimum' => 1,
            'maximum' => 365250,
        ],
    ];

    /**
     * Value to set.
     * If omitted, the default value for this field configured in [Project settings](ctp:api:type:CartsConfiguration) is assigned.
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
