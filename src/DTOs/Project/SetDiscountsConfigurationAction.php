<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class SetDiscountsConfigurationAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'discountsConfiguration',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\DiscountsConfiguration $discountsConfiguration;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discountsConfiguration' => $value instanceof \stdClass ? $this->discountsConfiguration = new \CommercetoolsSDK\DTOs\DiscountsConfiguration($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
