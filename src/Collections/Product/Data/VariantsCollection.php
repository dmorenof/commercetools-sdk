<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\Data;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Product\Variant> */
final class VariantsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\Variant::class;
}
