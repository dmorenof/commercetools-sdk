<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class ShippingRateInputSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\ShippingRateInput $oldShippingRateInput;
    public \CommercetoolsSDK\DTOs\ShippingRateInput $shippingRateInput;
}
