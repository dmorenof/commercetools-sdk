<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Agent;

final class StoreDistributionChannelsUnsupportedError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];
}
