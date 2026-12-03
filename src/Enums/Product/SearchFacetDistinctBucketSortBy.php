<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Product;

enum SearchFacetDistinctBucketSortBy: string
{
    case Count = 'count';
    case Key = 'key';
}
