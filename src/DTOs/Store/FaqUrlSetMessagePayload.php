<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class FaqUrlSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The `faqUrl` of the [Store](ctp:api:type:Store) after the [Set Faq Url](ctp:api:type:StoreSetFaqUrlAction) update action.
     */
    public string $faqUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'faqUrl' => is_string($value) ? $this->faqUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
