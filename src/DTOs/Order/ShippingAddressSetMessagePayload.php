<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class ShippingAddressSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Address $address;
    public \CommercetoolsSDK\DTOs\Address $oldAddress;
}
