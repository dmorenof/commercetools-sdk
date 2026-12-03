<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class BillingAddressAddedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'address',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Address $address;
}
