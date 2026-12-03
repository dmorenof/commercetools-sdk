<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Payment\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Transaction\Draft> */
final class TransactionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Transaction\Draft::class;
}
