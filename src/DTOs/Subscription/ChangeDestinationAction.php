<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Subscription;

final class ChangeDestinationAction extends \CommercetoolsSDK\DTOs\Subscription\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'destination',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Destination $destination;
}
