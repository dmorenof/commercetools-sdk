<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class SetExternalOAuthAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\External\OAuth $externalOAuth;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'externalOAuth' => $value instanceof \stdClass ? $this->externalOAuth = new \CommercetoolsSDK\DTOs\External\OAuth($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
