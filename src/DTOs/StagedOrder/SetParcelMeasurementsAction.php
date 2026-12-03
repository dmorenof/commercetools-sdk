<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetParcelMeasurementsAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Parcel\Measurements $measurements;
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

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'measurements' => $value instanceof \stdClass ? $this->measurements = new \CommercetoolsSDK\DTOs\Parcel\Measurements($value) : parent::assignMember($name, $value),
            'parcelId' => is_string($value) ? $this->parcelId = $value : parent::assignMember($name, $value),
            'parcelKey' => is_string($value) ? $this->parcelKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
