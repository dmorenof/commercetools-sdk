<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetParcelTrackingDataAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `id` of an existing [Parcel](ctp:api:type:Parcel).
     *
     * Either `parcelId` or `parcelKey` must be provided.
     */
    public string $parcelId;
    /**
     * `key` of an existing [Parcel](ctp:api:type:Parcel).
     *
     * Either `parcelId` or `parcelKey` must be provided.
     */
    public string $parcelKey;
    public \CommercetoolsSDK\DTOs\TrackingData $trackingData;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'parcelId' => is_string($value) ? $this->parcelId = $value : parent::assignMember($name, $value),
            'parcelKey' => is_string($value) ? $this->parcelKey = $value : parent::assignMember($name, $value),
            'trackingData' => $value instanceof \stdClass ? $this->trackingData = new \CommercetoolsSDK\DTOs\TrackingData($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
