<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\PagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Product> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product::class;
}
