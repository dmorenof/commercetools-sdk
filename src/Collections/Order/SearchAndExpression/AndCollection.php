<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Order\SearchAndExpression;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Order\SearchQuery> */
final class AndCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Order\SearchQuery::class;
}
