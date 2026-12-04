<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

class HttpDestinationAuthentication extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'AuthorizationHeader' => 'CommercetoolsSDK\\DTOs\\AuthorizationHeaderAuthentication',
        'AuthorizationHeaderAuthentication' => 'CommercetoolsSDK\\DTOs\\AuthorizationHeaderAuthentication',
        'AzureFunctions' => 'CommercetoolsSDK\\DTOs\\Azure\\FunctionsAuthentication',
        'AzureFunctionsAuthentication' => 'CommercetoolsSDK\\DTOs\\Azure\\FunctionsAuthentication',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
