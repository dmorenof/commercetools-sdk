<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class CreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'associateRole',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\AssociateRole $associateRole;
}
