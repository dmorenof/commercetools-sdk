<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class SetOrderSkipConfigurationAction extends \CommercetoolsSDK\DTOs\RecurringOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\SkipConfigurationDraft $skipConfigurationInputDraft;
    /**
     * Date and time (UTC) the Recurring Order will expire and stop generating new orders.
     * Format: date-time
     */
    public string $updatedExpiresAt;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'updatedExpiresAt' => is_string($value) ? $this->updatedExpiresAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
