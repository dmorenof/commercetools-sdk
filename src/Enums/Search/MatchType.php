<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Search;

enum MatchType: string
{
    case All = 'all';
    case Any = 'any';
}
