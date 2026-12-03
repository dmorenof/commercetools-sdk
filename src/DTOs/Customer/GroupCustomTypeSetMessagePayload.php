<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class GroupCustomTypeSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'customFields',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Custom\Fields $customFields;
    /**
     * `id` of the previous [Custom Type](ctp:api:type:Type). Absent if there was no previous Custom Type present.
     */
    public string $oldTypeId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customFields' => $value instanceof \stdClass ? $this->customFields = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'oldTypeId' => is_string($value) ? $this->oldTypeId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
