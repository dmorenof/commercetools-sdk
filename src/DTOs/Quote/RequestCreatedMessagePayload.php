<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class RequestCreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'quoteRequest',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Quote\Request $quoteRequest;
}
