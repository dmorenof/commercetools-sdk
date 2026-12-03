<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Invalid;

final class CredentialsError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];
}
