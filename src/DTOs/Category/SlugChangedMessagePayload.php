<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class SlugChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'slug',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $oldSlug;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
}
