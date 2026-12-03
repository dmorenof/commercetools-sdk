<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class RemoveCustomerGroupAssignmentAction extends \CommercetoolsSDK\DTOs\Customer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'customerGroup',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Customer\GroupResourceIdentifier $customerGroup;
}
