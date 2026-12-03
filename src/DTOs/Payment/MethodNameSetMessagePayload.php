<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodNameSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\LocalizedString $oldName;
}
