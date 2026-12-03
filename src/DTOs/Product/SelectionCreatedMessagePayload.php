<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SelectionCreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'productSelection',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Product\Selection $productSelection;
}
