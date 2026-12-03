<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Variant\Attributes;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Variant\AttributesAttributeMetadata> */
final class AttributesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Variant\AttributesAttributeMetadata::class;
}
