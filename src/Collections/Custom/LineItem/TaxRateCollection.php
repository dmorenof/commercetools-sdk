<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Custom\LineItem;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Method\TaxRate> */
final class TaxRateCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Method\TaxRate::class;
}
