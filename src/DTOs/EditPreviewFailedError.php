<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class EditPreviewFailedError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
        'result',
    ];

    public \CommercetoolsSDK\DTOs\Order\EditPreviewFailure $result;
}
