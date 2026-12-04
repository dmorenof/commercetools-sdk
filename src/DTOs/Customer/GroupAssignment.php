<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class GroupAssignment extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customerGroup',
    ];

    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
}
