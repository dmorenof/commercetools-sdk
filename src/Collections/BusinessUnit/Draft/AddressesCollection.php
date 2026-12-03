<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Base\Address> */
final class AddressesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Base\Address::class;
}
