<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class CodeCreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'discountCode',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Discount\Code $discountCode;
}
