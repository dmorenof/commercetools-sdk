<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class PredicateEvaluationFailedError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'errorByExtension',
        'message',
    ];

    public \CommercetoolsSDK\DTOs\Error\ByExtension $errorByExtension;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errorByExtension' => $value instanceof \stdClass ? $this->errorByExtension = new \CommercetoolsSDK\DTOs\Error\ByExtension($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
