<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Store\ResourceIdentifier> */
final class StoresCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Store\ResourceIdentifier::class;
}
