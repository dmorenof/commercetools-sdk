<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetAttributeInAllVariantsAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'name',
    ];

    /**
     * Name of the Attribute to set.
     */
    public string $name;
    /**
     * Whether only the staged Attributes are set. If `false`, both the current and staged Attributes are set.
     */
    public bool $staged;
    /**
     * Value to set for the Attributes. If omitted, any existing value is removed.
     *
     * The [AttributeType](ctp:api:type:AttributeType) determines the format of the Attribute `value` to be provided:
     *
     * - For [Enum Type](ctp:api:type:AttributeEnumType) and [Localized Enum Type](ctp:api:type:AttributeLocalizedEnumType),
     *   use the `key` of the [Plain Enum Value](ctp:api:type:AttributePlainEnumValue) or [Localized Enum Value](ctp:api:type:AttributeLocalizedEnumValue) objects,
     *   or the complete objects as `value`.
     * - For [Localizable Text Type](ctp:api:type:AttributeLocalizableTextType), use the [LocalizedString](ctp:api:type:LocalizedString) object as `value`.
     * - For [Money Type](ctp:api:type:AttributeMoneyType) Attributes, use the [Money](ctp:api:type:Money) object as `value`.
     * - For [Set Type](ctp:api:type:AttributeSetType) Attributes, use the entire `set` object  as `value`.
     * - For [Nested Type](ctp:api:type:AttributeNestedType) Attributes, use the list of values of all Attributes of the nested Product as `value`.
     * - For [Reference Type](ctp:api:type:AttributeReferenceType) Attributes, use the [Reference](ctp:api:type:Reference) object as `value`.
     */
    public mixed $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
