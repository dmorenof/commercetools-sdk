<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Store;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Channel\Reference> */
final class DistributionChannelsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Channel\Reference::class;
}
