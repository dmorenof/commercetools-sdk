<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Custom\FieldEnumType;

/** @extends \SDKGenerator\Runtime\TypedArray<\CommercetoolsSDK\DTOs\Custom\FieldEnumValue> */
final class ValuesCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\FieldEnumValue::class;
}
