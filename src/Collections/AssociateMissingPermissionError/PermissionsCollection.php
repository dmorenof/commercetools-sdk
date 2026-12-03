<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\AssociateMissingPermissionError;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\Enums\Permission> */
final class PermissionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\Permission::class;
}
