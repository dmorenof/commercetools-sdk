<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class GroupCreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'discountGroup',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Discount\Group $discountGroup;
}
