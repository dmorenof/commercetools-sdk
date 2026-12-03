<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class CreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'standalonePrice',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\StandalonePrice $standalonePrice;
}
