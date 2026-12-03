<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class CompanyNameSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The `companyName` that was set during the [Set Company Name](ctp:api:type:CustomerSetCompanyNameAction) update action.
     */
    public string $companyName;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'companyName' => is_string($value) ? $this->companyName = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
