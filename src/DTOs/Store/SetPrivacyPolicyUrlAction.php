<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class SetPrivacyPolicyUrlAction extends \CommercetoolsSDK\DTOs\Store\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. Must be an absolute `https` URL. If empty, any existing value is removed.
     */
    public string $privacyPolicyUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'privacyPolicyUrl' => is_string($value) ? $this->privacyPolicyUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
