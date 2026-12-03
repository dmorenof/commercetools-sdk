<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\State;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\Enums\State\RoleEnum> */
final class RolesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\State\RoleEnum::class;
}
