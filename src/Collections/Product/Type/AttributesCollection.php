<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\Type;

/** @extends \SDKGenerator\Runtime\TypedArray<\CommercetoolsSDK\DTOs\Attribute\Definition> */
final class AttributesCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\Definition::class;
}
