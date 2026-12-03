<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class FaqUrlSetMessage extends \CommercetoolsSDK\DTOs\Message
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
