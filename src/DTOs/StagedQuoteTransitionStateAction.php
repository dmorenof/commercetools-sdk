<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StagedQuoteTransitionStateAction extends \CommercetoolsSDK\DTOs\StagedQuoteUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'state',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Switch validations on or off.
     */
    public bool $force;
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'force' => is_bool($value) ? $this->force = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
