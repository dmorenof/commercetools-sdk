<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Associate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\AssociateRole\Assignment> */
final class RoleAssignmentsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\AssociateRole\Assignment::class;
}
