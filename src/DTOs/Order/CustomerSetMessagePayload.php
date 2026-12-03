<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class CustomerSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
    public \CommercetoolsSDK\DTOs\Customer\Reference $oldCustomer;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $oldCustomerGroup;
}
