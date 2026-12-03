<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class IndexingInProgressError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];
}
