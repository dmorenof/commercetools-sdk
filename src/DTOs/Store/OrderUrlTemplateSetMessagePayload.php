<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class OrderUrlTemplateSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The `orderUrlTemplate` of the [Store](ctp:api:type:Store) after the [Set Order Url Template](ctp:api:type:StoreSetOrderUrlTemplateAction) update action.
     */
    public string $orderUrlTemplate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'orderUrlTemplate' => is_string($value) ? $this->orderUrlTemplate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
