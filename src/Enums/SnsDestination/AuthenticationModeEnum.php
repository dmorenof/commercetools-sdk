<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\SnsDestination;

enum AuthenticationModeEnum: string
{
    case Credentials = 'Credentials';
    case IAM = 'IAM';
}
