<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Product\VariantDraft> */
final class VariantsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\VariantDraft::class;
}
