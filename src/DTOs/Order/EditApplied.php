<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class EditApplied extends \CommercetoolsSDK\DTOs\Order\EditResult
{
    public const array REQUIRED_FIELDS = [
        'appliedAt',
        'excerptAfterEdit',
        'excerptBeforeEdit',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Date and time (UTC) the Order was edited.
     * Format: date-time
     */
    public string $appliedAt;
    public \CommercetoolsSDK\DTOs\Order\Excerpt $excerptAfterEdit;
    public \CommercetoolsSDK\DTOs\Order\Excerpt $excerptBeforeEdit;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'appliedAt' => is_string($value) ? $this->appliedAt = $value : parent::assignMember($name, $value),
            'excerptAfterEdit' => $value instanceof \stdClass ? $this->excerptAfterEdit = new \CommercetoolsSDK\DTOs\Order\Excerpt($value) : parent::assignMember($name, $value),
            'excerptBeforeEdit' => $value instanceof \stdClass ? $this->excerptBeforeEdit = new \CommercetoolsSDK\DTOs\Order\Excerpt($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
