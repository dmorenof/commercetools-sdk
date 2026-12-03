<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\McpServer;

enum AuthenticationMode: string
{
    case ClientCredentials = 'ClientCredentials';
    case CommercetoolsIdentity = 'CommercetoolsIdentity';
}
