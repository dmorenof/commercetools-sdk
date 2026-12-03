<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit\AddressChangedMessage;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\Enums\AddressRole> */
final class AddressRolesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\AddressRole::class;
}
