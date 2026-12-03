<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class PaymentAddedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'paymentRef',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Payment\Reference $paymentRef;
}
