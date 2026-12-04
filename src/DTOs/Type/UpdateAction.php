<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Type;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'TypeAddEnumValueAction' => 'CommercetoolsSDK\\DTOs\\Type\\AddEnumValueAction',
        'TypeAddFieldDefinitionAction' => 'CommercetoolsSDK\\DTOs\\Type\\AddFieldDefinitionAction',
        'TypeAddLocalizedEnumValueAction' => 'CommercetoolsSDK\\DTOs\\Type\\AddLocalizedEnumValueAction',
        'TypeChangeEnumValueLabelAction' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeEnumValueLabelAction',
        'TypeChangeEnumValueOrderAction' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeEnumValueOrderAction',
        'TypeChangeFieldDefinitionLabelAction' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeFieldDefinitionLabelAction',
        'TypeChangeFieldDefinitionOrderAction' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeFieldDefinitionOrderAction',
        'TypeChangeInputHintAction' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeInputHintAction',
        'TypeChangeKeyAction' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeKeyAction',
        'TypeChangeLabelAction' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeLabelAction',
        'TypeChangeLocalizedEnumValueLabelAction' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeLocalizedEnumValueLabelAction',
        'TypeChangeLocalizedEnumValueOrderAction' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeLocalizedEnumValueOrderAction',
        'TypeChangeNameAction' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeNameAction',
        'TypeRemoveEnumValuesAction' => 'CommercetoolsSDK\\DTOs\\Type\\RemoveEnumValuesAction',
        'TypeRemoveFieldDefinitionAction' => 'CommercetoolsSDK\\DTOs\\Type\\RemoveFieldDefinitionAction',
        'TypeRemoveLocalizedEnumValuesAction' => 'CommercetoolsSDK\\DTOs\\Type\\RemoveLocalizedEnumValuesAction',
        'TypeSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Type\\SetDescriptionAction',
        'addEnumValue' => 'CommercetoolsSDK\\DTOs\\Type\\AddEnumValueAction',
        'addFieldDefinition' => 'CommercetoolsSDK\\DTOs\\Type\\AddFieldDefinitionAction',
        'addLocalizedEnumValue' => 'CommercetoolsSDK\\DTOs\\Type\\AddLocalizedEnumValueAction',
        'changeEnumValueLabel' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeEnumValueLabelAction',
        'changeEnumValueOrder' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeEnumValueOrderAction',
        'changeFieldDefinitionLabel' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeFieldDefinitionLabelAction',
        'changeFieldDefinitionOrder' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeFieldDefinitionOrderAction',
        'changeInputHint' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeInputHintAction',
        'changeKey' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeKeyAction',
        'changeLabel' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeLabelAction',
        'changeLocalizedEnumValueLabel' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeLocalizedEnumValueLabelAction',
        'changeLocalizedEnumValueOrder' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeLocalizedEnumValueOrderAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\Type\\ChangeNameAction',
        'removeEnumValues' => 'CommercetoolsSDK\\DTOs\\Type\\RemoveEnumValuesAction',
        'removeFieldDefinition' => 'CommercetoolsSDK\\DTOs\\Type\\RemoveFieldDefinitionAction',
        'removeLocalizedEnumValues' => 'CommercetoolsSDK\\DTOs\\Type\\RemoveLocalizedEnumValuesAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\Type\\SetDescriptionAction',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public string $action;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'action' => is_string($value) ? $this->action = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
