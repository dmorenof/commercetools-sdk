<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class ChangeDestinationAction extends \CommercetoolsSDK\DTOs\Extension\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'destination',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Extension\Destination $destination;
}
