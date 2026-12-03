<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Asset;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Asset\Source> */
final class SourcesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Asset\Source::class;
}
