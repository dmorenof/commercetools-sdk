<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class CreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'productProjection',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Product\Projection $productProjection;
}
