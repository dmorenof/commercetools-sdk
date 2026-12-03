<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Store\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Product\SelectionSettingDraft> */
final class ProductSelectionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\SelectionSettingDraft::class;
}
