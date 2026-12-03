<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\RangeFacetResult;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Facet\Range> */
final class RangesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Facet\Range::class;
}
