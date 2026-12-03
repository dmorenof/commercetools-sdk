<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetCustomerIdAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `id` of an existing [Customer](ctp:api:type:Customer).
     * If omitted, any existing value is removed.
     */
    public string $customerId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customerId' => is_string($value) ? $this->customerId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
