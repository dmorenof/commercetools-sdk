<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\AssociateDraft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\AssociateRole\AssignmentDraft> */
final class RoleAssignmentsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\AssociateRole\AssignmentDraft::class;
}
