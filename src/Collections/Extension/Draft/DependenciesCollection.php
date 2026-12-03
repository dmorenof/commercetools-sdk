<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Extension\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Extension\ResourceIdentifier> */
final class DependenciesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Extension\ResourceIdentifier::class;
}
