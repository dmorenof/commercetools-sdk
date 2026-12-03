<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Zone;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Location> */
final class LocationsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Location::class;
}
