<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Rule;

final class ApproverDraft extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateRole',
    ];

    public \CommercetoolsSDK\DTOs\AssociateRole\ResourceIdentifier $associateRole;
}
