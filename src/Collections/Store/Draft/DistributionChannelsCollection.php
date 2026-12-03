<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Store\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Channel\ResourceIdentifier> */
final class DistributionChannelsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier::class;
}
