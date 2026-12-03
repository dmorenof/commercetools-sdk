<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\TaxCategory;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\TaxRate> */
final class RatesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\TaxRate::class;
}
