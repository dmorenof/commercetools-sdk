<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class CustomerGroupAssignmentsSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * Customer Groups assigned to the Business Unit during the [Set CustomerGroupAssignments](ctp:api:type:BusinessUnitSetCustomerGroupAssignmentsAction) update action.
     */
    public \CommercetoolsSDK\Collections\BusinessUnit\GroupAssignmentsCollection $customerGroupAssignments;
    /**
     * Customer Groups assigned to the Business Unit before the [Set CustomerGroupAssignments](ctp:api:type:BusinessUnitSetCustomerGroupAssignmentsAction) update action.
     */
    public \CommercetoolsSDK\Collections\BusinessUnit\GroupAssignmentsCollection $oldCustomerGroupAssignments;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customerGroupAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customerGroupAssignments = new \CommercetoolsSDK\Collections\BusinessUnit\GroupAssignmentsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Customer\GroupAssignment::class)) : parent::assignMember($name, $value),
            'oldCustomerGroupAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->oldCustomerGroupAssignments = new \CommercetoolsSDK\Collections\BusinessUnit\GroupAssignmentsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Customer\GroupAssignment::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
