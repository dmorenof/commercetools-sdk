<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ReferenceExistsError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];

    public \CommercetoolsSDK\Enums\ReferenceTypeId $referencedBy;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'referencedBy' => is_string($value) ? $this->referencedBy = \CommercetoolsSDK\Enums\ReferenceTypeId::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
