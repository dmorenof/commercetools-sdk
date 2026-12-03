<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class CheckoutUrlTemplateSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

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
