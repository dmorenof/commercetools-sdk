<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class SetMethodInfoTokenAction extends \CommercetoolsSDK\DTOs\Payment\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Payment\MethodToken $token;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'token' => $value instanceof \stdClass ? $this->token = new \CommercetoolsSDK\DTOs\Payment\MethodToken($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
