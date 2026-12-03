<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\SearchFacetResultBucket;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Product\SearchFacetResultBucketEntry> */
final class BucketsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\SearchFacetResultBucketEntry::class;
}
