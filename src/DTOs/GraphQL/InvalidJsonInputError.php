<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class InvalidJsonInputError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'detailedErrorMessage',
    ];

    /**
     * Further explanation about why the JSON is invalid.
     */
    public string $detailedErrorMessage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'detailedErrorMessage' => is_string($value) ? $this->detailedErrorMessage = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
