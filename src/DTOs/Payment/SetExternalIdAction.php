<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class SetExternalIdAction extends \CommercetoolsSDK\DTOs\Payment\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public string $externalId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'externalId' => is_string($value) ? $this->externalId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
