<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class CompanyNameSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
