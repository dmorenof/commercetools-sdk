<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\SearchMatchingVariants;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Product\SearchMatchingVariantEntry> */
final class MatchedVariantsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\SearchMatchingVariantEntry::class;
}
