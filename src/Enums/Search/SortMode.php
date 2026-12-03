<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Search;

enum SortMode: string
{
    case Avg = 'avg';
    case Max = 'max';
    case Min = 'min';
    case Sum = 'sum';
}
