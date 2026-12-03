<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\McpServer\TypeTool;

enum OperationTypeEnum: string
{
    case Read = 'read';
    case Write = 'write';
}
