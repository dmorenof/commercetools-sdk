<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class NotConfiguredForLanguagesError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];

    /**
     * Languages configured for the Store.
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
