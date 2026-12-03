<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Customer\Draft;

enum AuthenticationModeEnum: string
{
    case ExternalAuth = 'ExternalAuth';
    case Password = 'Password';
}
