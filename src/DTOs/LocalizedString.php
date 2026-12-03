<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/** @extends \Dmorenof\SdkRuntime\Map<string> */
final class LocalizedString extends \Dmorenof\SdkRuntime\Map
{
    protected const string VALUE_TYPE = 'string';
    protected const bool VALUE_NULLABLE = false;
}
