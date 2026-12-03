<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product\SearchError;

final class Response extends \CommercetoolsSDK\DTOs\Error\Response
{
    public const array REQUIRED_FIELDS = [
        'message',
        'statusCode',
    ];
}
