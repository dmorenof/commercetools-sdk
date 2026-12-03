<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\PagedSearch\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Product\SearchFacetResult> */
final class FacetsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\SearchFacetResult::class;
}
