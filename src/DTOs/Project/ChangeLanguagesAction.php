<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class ChangeLanguagesAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'languages',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set.
     *
     * If set to an empty value, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     *
     * If a language in use by a [Store](ctp:api:type:Store) is removed, a [LanguageUsedInStores](ctp:api:type:LanguageUsedInStoresError) error is returned.
     */
    public \CommercetoolsSDK\Collections\StringCollection $languages;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'languages' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->languages = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
