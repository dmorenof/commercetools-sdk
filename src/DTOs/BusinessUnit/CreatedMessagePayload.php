<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class CreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'businessUnit',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit $businessUnit;
}
