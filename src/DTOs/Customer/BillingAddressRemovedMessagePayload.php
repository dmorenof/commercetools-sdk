<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class BillingAddressRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'address',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Address $address;
}
