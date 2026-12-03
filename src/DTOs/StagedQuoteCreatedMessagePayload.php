<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StagedQuoteCreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'stagedQuote',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\StagedQuote $stagedQuote;
}
