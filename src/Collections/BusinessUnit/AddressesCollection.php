<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Address> */
final class AddressesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Address::class;
}
