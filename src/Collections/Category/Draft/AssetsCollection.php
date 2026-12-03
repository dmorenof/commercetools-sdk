<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Category\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Asset\Draft> */
final class AssetsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Asset\Draft::class;
}
