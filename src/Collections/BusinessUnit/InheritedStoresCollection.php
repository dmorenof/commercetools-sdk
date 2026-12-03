<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Store\KeyReference> */
final class InheritedStoresCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Store\KeyReference::class;
}
