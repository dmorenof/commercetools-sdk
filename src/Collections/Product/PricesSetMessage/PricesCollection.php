<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\PricesSetMessage;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Price> */
final class PricesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Price::class;
}
