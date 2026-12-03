<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Delivery;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Parcel> */
final class ParcelsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Parcel::class;
}
