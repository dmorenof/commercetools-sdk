<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Store;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Store\Country> */
final class CountriesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Store\Country::class;
}
