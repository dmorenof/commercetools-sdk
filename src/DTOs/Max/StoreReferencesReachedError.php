<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Max;

final class StoreReferencesReachedError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];
}
