<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class ChangeCartsConfigurationAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'cartsConfiguration',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\CartsConfiguration $cartsConfiguration;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cartsConfiguration' => $value instanceof \stdClass ? $this->cartsConfiguration = new \CommercetoolsSDK\DTOs\CartsConfiguration($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
