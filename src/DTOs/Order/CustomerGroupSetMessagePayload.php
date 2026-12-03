<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class CustomerGroupSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $oldCustomerGroup;
}
