<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class CustomerGroupAssignmentRemovedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customerGroupAssignment',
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

    public \CommercetoolsSDK\DTOs\Customer\GroupAssignment $customerGroupAssignment;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customerGroupAssignment' => $value instanceof \stdClass ? $this->customerGroupAssignment = new \CommercetoolsSDK\DTOs\Customer\GroupAssignment($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
