<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\DiscountPatternTarget;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\PatternComponent> */
final class TargetPatternCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\PatternComponent::class;
}
