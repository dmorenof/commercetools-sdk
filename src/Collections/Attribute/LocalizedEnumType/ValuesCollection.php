<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Attribute\LocalizedEnumType;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Attribute\LocalizedEnumValue> */
final class ValuesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\LocalizedEnumValue::class;
}
