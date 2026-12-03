<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class GeoJsonPoint extends \CommercetoolsSDK\DTOs\GeoJson
{
    public const array REQUIRED_FIELDS = [
        'coordinates',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Longitude (stored on index `[0]`) and latitude (stored on index `[1]`) of the [Point](https://datatracker.ietf.org/doc/html/rfc7946#section-3.1.2).
     */
    public \CommercetoolsSDK\Collections\FloatCollection $coordinates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'coordinates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_float($item)) ? $this->coordinates = new \CommercetoolsSDK\Collections\FloatCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
