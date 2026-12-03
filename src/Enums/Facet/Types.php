<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Facet;

enum Types: string
{
    case Filter = 'filter';
    case Range = 'range';
    case Terms = 'terms';
}
