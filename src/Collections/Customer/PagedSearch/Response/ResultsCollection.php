<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Customer\PagedSearch\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Customer\SearchResult> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Customer\SearchResult::class;
}
