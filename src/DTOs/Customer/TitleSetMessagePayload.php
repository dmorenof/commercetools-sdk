<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class TitleSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The `title` that was set during the [Set Title](ctp:api:type:CustomerSetTitleAction) update action.
     */
    public string $title;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
