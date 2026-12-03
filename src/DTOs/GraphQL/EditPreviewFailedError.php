<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class EditPreviewFailedError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'result',
    ];

    public \CommercetoolsSDK\DTOs\Order\EditPreviewFailure $result;
}
