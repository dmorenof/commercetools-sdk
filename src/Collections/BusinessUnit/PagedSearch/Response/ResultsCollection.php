<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit\PagedSearch\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\BusinessUnit\SearchResult> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\BusinessUnit\SearchResult::class;
}
