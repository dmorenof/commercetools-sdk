<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Channel;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\Enums\Channel\RoleEnum> */
final class RolesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\Channel\RoleEnum::class;
}
