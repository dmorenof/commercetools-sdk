<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class SetAdditionalContextAction extends \CommercetoolsSDK\DTOs\Extension\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'additionalContext',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Extension\AdditionalContextDraft $additionalContext;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additionalContext' => $value instanceof \stdClass ? $this->additionalContext = new \CommercetoolsSDK\DTOs\Extension\AdditionalContextDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
