<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class CreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'category',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Category $category;
}
