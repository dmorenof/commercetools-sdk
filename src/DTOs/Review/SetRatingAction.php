<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Review;

final class SetRatingAction extends \CommercetoolsSDK\DTOs\Review\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'rating' => [
            'minimum' => -100,
            'maximum' => 100,
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. If omitted, any existing value is removed.
     * Format: int32
     */
    public int $rating {
        set {
            $this->assigning('rating', $value);
            $this->rating = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'rating' => is_int($value) ? $this->rating = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
