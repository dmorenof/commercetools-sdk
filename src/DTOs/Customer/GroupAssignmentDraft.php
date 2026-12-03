<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class GroupAssignmentDraft extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customerGroup',
    ];

    public \CommercetoolsSDK\DTOs\Customer\GroupResourceIdentifier $customerGroup;
}
