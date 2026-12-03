<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\SqsDestination;

enum AuthenticationModeEnum: string
{
    case Credentials = 'Credentials';
    case IAM = 'IAM';
}
