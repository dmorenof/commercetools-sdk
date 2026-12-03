<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class RequestCustomerChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'customer',
        'previousCustomer',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    public \CommercetoolsSDK\DTOs\Customer\Reference $previousCustomer;
}
