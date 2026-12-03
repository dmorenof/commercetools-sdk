<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ReplicaMyCartDraft extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'reference',
    ];

    public \CommercetoolsSDK\DTOs\ReplicaMyCartDraft\ReferenceDTO $reference;
}
