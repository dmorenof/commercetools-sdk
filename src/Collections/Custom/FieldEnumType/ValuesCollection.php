<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Custom\FieldEnumType;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Custom\FieldEnumValue> */
final class ValuesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\FieldEnumValue::class;
}
