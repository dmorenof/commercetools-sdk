<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cannot;

final class ChangeReservationExpiryWarning extends \CommercetoolsSDK\DTOs\WarningObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'lineItemId',
        'message',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * The ID of the Line Item.
     */
    public string $lineItemId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
