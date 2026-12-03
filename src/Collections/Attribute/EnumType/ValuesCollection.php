<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Attribute\EnumType;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Attribute\PlainEnumValue> */
final class ValuesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\PlainEnumValue::class;
}
