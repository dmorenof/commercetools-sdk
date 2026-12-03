<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetCustomLineItemCustomTypeAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `id` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemId;
    /**
     * `key` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemKey;
    public \CommercetoolsSDK\DTOs\Field\Container $fields;
    public \CommercetoolsSDK\DTOs\Type\ResourceIdentifier $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            'customLineItemKey' => is_string($value) ? $this->customLineItemKey = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \CommercetoolsSDK\DTOs\Type\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
