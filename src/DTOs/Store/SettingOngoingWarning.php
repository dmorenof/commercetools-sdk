<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class SettingOngoingWarning extends \CommercetoolsSDK\DTOs\WarningObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;
}
