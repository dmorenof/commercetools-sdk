<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\PagedQueryResponse;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Base\Resource> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Base\Resource::class;
}
