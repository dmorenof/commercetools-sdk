<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class CreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'quote',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Quote $quote;
}
