<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Order\Search\Request;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Order\SearchSorting> */
final class SortCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Order\SearchSorting::class;
}
