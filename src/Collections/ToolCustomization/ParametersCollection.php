<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ToolCustomization;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ParameterOverride> */
final class ParametersCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ParameterOverride::class;
}
