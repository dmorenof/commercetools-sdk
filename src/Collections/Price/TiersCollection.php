<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Price;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Price\Tier> */
final class TiersCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Price\Tier::class;
}
