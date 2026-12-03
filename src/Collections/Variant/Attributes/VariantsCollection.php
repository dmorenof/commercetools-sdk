<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Variant\Attributes;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Variant\AttributesVariant> */
final class VariantsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Variant\AttributesVariant::class;
}
