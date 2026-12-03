<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class CheckoutUrlTemplateSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * The `checkoutUrlTemplate` of the [Store](ctp:api:type:Store) after the [Set Checkout Url Template](ctp:api:type:StoreSetCheckoutUrlTemplateAction) update action.
     */
    public string $checkoutUrlTemplate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'checkoutUrlTemplate' => is_string($value) ? $this->checkoutUrlTemplate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
