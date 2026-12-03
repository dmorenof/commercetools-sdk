<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Store;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Product\SelectionSetting> */
final class ProductSelectionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\SelectionSetting::class;
}
