<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\External;

final class OAuthFailedError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];
}
