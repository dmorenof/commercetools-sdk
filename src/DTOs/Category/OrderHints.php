<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

/** @extends \Dmorenof\SdkRuntime\Map<string> */
final class OrderHints extends \Dmorenof\SdkRuntime\Map
{
    protected const string VALUE_TYPE = 'string';
    protected const bool VALUE_NULLABLE = false;
    protected const array VALUE_VALIDATION = [
        'pattern' => '^0\\.[0-9]*[1-9]$',
    ];
}
