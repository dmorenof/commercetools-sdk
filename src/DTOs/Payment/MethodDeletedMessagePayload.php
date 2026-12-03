<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodDeletedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'paymentMethod',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Payment\Method $paymentMethod;
}
