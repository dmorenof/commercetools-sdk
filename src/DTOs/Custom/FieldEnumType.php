<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

final class FieldEnumType extends \CommercetoolsSDK\DTOs\Field\Type
{
    public const array REQUIRED_FIELDS = [
        'name',
        'values',
    ];

    /**
     * Allowed values.
     */
    public \CommercetoolsSDK\Collections\Custom\FieldEnumType\ValuesCollection $values;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'values' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->values = new \CommercetoolsSDK\Collections\Custom\FieldEnumType\ValuesCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Custom\FieldEnumValue::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
