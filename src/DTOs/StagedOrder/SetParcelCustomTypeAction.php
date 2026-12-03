<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetParcelCustomTypeAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Field\Container $fields;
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
    public \CommercetoolsSDK\DTOs\Type\ResourceIdentifier $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'parcelId' => is_string($value) ? $this->parcelId = $value : parent::assignMember($name, $value),
            'parcelKey' => is_string($value) ? $this->parcelKey = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \CommercetoolsSDK\DTOs\Type\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
