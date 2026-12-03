<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ImageProcessingOngoingWarning extends \CommercetoolsSDK\DTOs\WarningObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;
}
