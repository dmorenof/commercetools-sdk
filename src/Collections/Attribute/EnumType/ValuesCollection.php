<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Attribute\EnumType;

/** @extends \SDKGenerator\Runtime\TypedArray<\CommercetoolsSDK\DTOs\Attribute\PlainEnumValue> */
final class ValuesCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\PlainEnumValue::class;
}
