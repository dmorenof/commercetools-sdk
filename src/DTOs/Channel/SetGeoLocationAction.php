<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Channel;

final class SetGeoLocationAction extends \CommercetoolsSDK\DTOs\Channel\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\GeoJson $geoLocation;
}
