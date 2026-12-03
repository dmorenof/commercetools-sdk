<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit\Search\Request;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Search\Sorting> */
final class SortCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Search\Sorting::class;
}
