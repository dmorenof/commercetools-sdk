<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Zone;

final class RemoveLocationAction extends \CommercetoolsSDK\DTOs\Zone\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'location',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Location $location;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'location' => $value instanceof \stdClass ? $this->location = new \CommercetoolsSDK\DTOs\Location($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
