<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class ExtensionChainTooWideError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
    ];
}
