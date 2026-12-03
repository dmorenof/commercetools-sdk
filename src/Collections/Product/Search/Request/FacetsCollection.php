<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\Search\Request;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Product\SearchFacetExpression> */
final class FacetsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\SearchFacetExpression::class;
}
