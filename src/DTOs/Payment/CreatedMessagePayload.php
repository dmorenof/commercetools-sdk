<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class CreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'payment',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Payment $payment;
}
