<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class DefaultBillingAddressSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Address $address;
}
