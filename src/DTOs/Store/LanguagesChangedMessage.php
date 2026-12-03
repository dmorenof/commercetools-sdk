<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class LanguagesChangedMessage extends \CommercetoolsSDK\DTOs\Message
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
     * [Locales](ctp:api:type:Locale) added to the [Store](ctp:api:type:Store) after the [Set Languages](ctp:api:type:StoreSetLanguagesAction) update action.
     */
    public \CommercetoolsSDK\Collections\StringCollection $addedLanguages;
    /**
     * [Locales](ctp:api:type:Locale) removed from the [Store](ctp:api:type:Store) during the [Set Languages](ctp:api:type:StoreSetLanguagesAction) update action.
     */
    public \CommercetoolsSDK\Collections\StringCollection $removedLanguages;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addedLanguages' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->addedLanguages = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'removedLanguages' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->removedLanguages = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
