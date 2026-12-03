<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class CreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'customer',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Customer $customer;
}
