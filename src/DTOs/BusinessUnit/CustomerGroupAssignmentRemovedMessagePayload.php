<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class CustomerGroupAssignmentRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'customerGroupAssignment',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Customer\GroupAssignment $customerGroupAssignment;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customerGroupAssignment' => $value instanceof \stdClass ? $this->customerGroupAssignment = new \CommercetoolsSDK\DTOs\Customer\GroupAssignment($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
