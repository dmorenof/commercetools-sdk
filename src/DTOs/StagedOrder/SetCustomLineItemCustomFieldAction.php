<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetCustomLineItemCustomFieldAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'name',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `id` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemId;
    /**
     * `key` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemKey;
    /**
     * Name of the [Custom Field](/api/projects/custom-fields).
     */
    public string $name;
    /**
     * The value of a Custom Field.
     * The data type of the value depends on the specific [FieldType](ctp:api:type:FieldType) given in the `type` field of the [FieldDefinition](ctp:api:type:FieldDefinition) for a Custom Field.
     * It can be any of the following:
     *
     * | Field type                                                 | Data type                                                                                                                                                                 |
     * | ---------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
     * | [CustomFieldBooleanType](ctp:api:type:CustomFieldBooleanType)                 | Boolean (`true` or `false`)                                                                                                                                                     |
     * | [CustomFieldStringType](ctp:api:type:CustomFieldStringType)                   | String                                                                                                                                                                |
     * | [CustomFieldLocalizedStringType](ctp:api:type:CustomFieldLocalizedStringType) | [LocalizedString](ctp:api:type:LocalizedString)                                                                                                                             |
     * | [CustomFieldEnumType](ctp:api:type:CustomFieldEnumType)                       | String. Must be a `key` of one of the [EnumValues](ctp:api:type:CustomFieldEnumValue) defined in the [EnumType](ctp:api:type:CustomFieldEnumType)                                     |
     * | [CustomFieldLocalizedEnumType](ctp:api:type:CustomFieldLocalizedEnumType)     | String. Must be a `key` of one of the [LocalizedEnumValues](ctp:api:type:CustomFieldLocalizedEnumValue) defined in the [LocalizedEnumType](ctp:api:type:CustomFieldLocalizedEnumType) |
     * | [CustomFieldNumberType](ctp:api:type:CustomFieldNumberType)                   | Number                                                                                                                                                                |
     * | [CustomFieldMoneyType](ctp:api:type:CustomFieldMoneyType)                     | [CentPrecisionMoney](ctp:api:type:CentPrecisionMoney)                                                                                                                                         |
     * | [CustomFieldDateType](ctp:api:type:CustomFieldDateType)                       | [Date](ctp:api:type:Date)                                                                                                                                                   |
     * | [CustomFieldTimeType](ctp:api:type:CustomFieldTimeType)                       | [Time](ctp:api:type:Time)                                                                                                                                                   |
     * | [CustomFieldDateTimeType](ctp:api:type:CustomFieldDateTimeType)               | [DateTime](ctp:api:type:DateTime)                                                                                                                                           |
     * | [CustomFieldReferenceType](ctp:api:type:CustomFieldReferenceType)             | [Reference](ctp:api:type:Reference) identified by `id` only. Does not support [KeyReference](ctp:api:type:KeyReference).                                                                                                                                          |
     * | [CustomFieldSetType](ctp:api:type:CustomFieldSetType)                         | JSON array without duplicates consisting of [CustomFieldValues](ctp:api:type:CustomFieldValue) of a single [FieldType](ctp:api:type:FieldType). For example, a Custom Field of SetType of DateType takes a JSON array of mutually different Dates for its value. The order of items in the array is not fixed. For more examples, see the [example FieldContainer](ctp:api:type:FieldContainer).|
     */
    public mixed $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            'customLineItemKey' => is_string($value) ? $this->customLineItemKey = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
