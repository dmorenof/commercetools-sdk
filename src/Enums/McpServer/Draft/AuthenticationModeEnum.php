<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\McpServer\Draft;

enum AuthenticationModeEnum: string
{
    case ClientCredentials = 'ClientCredentials';
    case CommercetoolsIdentity = 'CommercetoolsIdentity';
}
