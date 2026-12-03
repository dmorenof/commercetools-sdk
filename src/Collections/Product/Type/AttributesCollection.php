<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\Type;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Attribute\Definition> */
final class AttributesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\Definition::class;
}
