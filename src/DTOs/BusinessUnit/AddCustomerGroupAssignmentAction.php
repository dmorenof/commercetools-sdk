<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class AddCustomerGroupAssignmentAction extends \CommercetoolsSDK\DTOs\BusinessUnit\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'customerGroupAssignment',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Customer\GroupAssignmentDraft $customerGroupAssignment;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customerGroupAssignment' => $value instanceof \stdClass ? $this->customerGroupAssignment = new \CommercetoolsSDK\DTOs\Customer\GroupAssignmentDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
