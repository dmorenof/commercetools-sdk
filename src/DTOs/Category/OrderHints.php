<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

/** @extends \SDKGenerator\Runtime\Map<string> */
final class OrderHints extends \SDKGenerator\Runtime\Map
{
    protected const string VALUE_TYPE = 'string';
    protected const bool VALUE_NULLABLE = false;
    protected const array VALUE_VALIDATION = [
        'pattern' => '^0\\.[0-9]*[1-9]$',
    ];
}
