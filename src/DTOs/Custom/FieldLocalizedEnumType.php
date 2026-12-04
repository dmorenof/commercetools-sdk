<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

final class FieldLocalizedEnumType extends \CommercetoolsSDK\DTOs\Field\Type
{
    public const array REQUIRED_FIELDS = [
        'name',
        'values',
    ];

    /**
     * Allowed values.
     */
    public \CommercetoolsSDK\Collections\Cart\ClassificationType\ValuesCollection $values;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'values' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->values = new \CommercetoolsSDK\Collections\Cart\ClassificationType\ValuesCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Custom\FieldLocalizedEnumValue::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
