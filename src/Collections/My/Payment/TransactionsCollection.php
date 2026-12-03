<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\My\Payment;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Transaction> */
final class TransactionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Transaction::class;
}
