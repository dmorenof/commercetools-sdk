<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Search\AndExpression;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Search\Query> */
final class AndCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Search\Query::class;
}
