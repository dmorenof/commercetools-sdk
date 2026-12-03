<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\DiscountPagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Cart\Discount> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Cart\Discount::class;
}
