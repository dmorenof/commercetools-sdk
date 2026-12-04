<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

class TypeUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'ProductTypeAddAttributeDefinitionAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeAddAttributeDefinitionAction',
        'ProductTypeAddLocalizedEnumValueAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeAddLocalizedEnumValueAction',
        'ProductTypeAddPlainEnumValueAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeAddPlainEnumValueAction',
        'ProductTypeChangeAttributeConstraintAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeAttributeConstraintAction',
        'ProductTypeChangeAttributeNameAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeAttributeNameAction',
        'ProductTypeChangeAttributeOrderAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeAttributeOrderAction',
        'ProductTypeChangeAttributeOrderByNameAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeAttributeOrderByNameAction',
        'ProductTypeChangeDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeDescriptionAction',
        'ProductTypeChangeEnumKeyAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeEnumKeyAction',
        'ProductTypeChangeInputHintAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeInputHintAction',
        'ProductTypeChangeIsSearchableAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeIsSearchableAction',
        'ProductTypeChangeLabelAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeLabelAction',
        'ProductTypeChangeLocalizedEnumValueLabelAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeLocalizedEnumValueLabelAction',
        'ProductTypeChangeLocalizedEnumValueOrderAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeLocalizedEnumValueOrderAction',
        'ProductTypeChangeNameAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeNameAction',
        'ProductTypeChangePlainEnumValueLabelAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangePlainEnumValueLabelAction',
        'ProductTypeChangePlainEnumValueOrderAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangePlainEnumValueOrderAction',
        'ProductTypeRemoveAttributeDefinitionAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeRemoveAttributeDefinitionAction',
        'ProductTypeRemoveEnumValuesAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeRemoveEnumValuesAction',
        'ProductTypeSetInputTipAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeSetInputTipAction',
        'ProductTypeSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeSetKeyAction',
        'ProductTypeSetSavedToLineItemAction' => 'CommercetoolsSDK\\DTOs\\Product\\TypeSetSavedToLineItemAction',
        'addAttributeDefinition' => 'CommercetoolsSDK\\DTOs\\Product\\TypeAddAttributeDefinitionAction',
        'addLocalizedEnumValue' => 'CommercetoolsSDK\\DTOs\\Product\\TypeAddLocalizedEnumValueAction',
        'addPlainEnumValue' => 'CommercetoolsSDK\\DTOs\\Product\\TypeAddPlainEnumValueAction',
        'changeAttributeConstraint' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeAttributeConstraintAction',
        'changeAttributeName' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeAttributeNameAction',
        'changeAttributeOrder' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeAttributeOrderAction',
        'changeAttributeOrderByName' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeAttributeOrderByNameAction',
        'changeDescription' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeDescriptionAction',
        'changeEnumKey' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeEnumKeyAction',
        'changeInputHint' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeInputHintAction',
        'changeIsSearchable' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeIsSearchableAction',
        'changeLabel' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeLabelAction',
        'changeLocalizedEnumValueLabel' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeLocalizedEnumValueLabelAction',
        'changeLocalizedEnumValueOrder' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeLocalizedEnumValueOrderAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangeNameAction',
        'changePlainEnumValueLabel' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangePlainEnumValueLabelAction',
        'changePlainEnumValueOrder' => 'CommercetoolsSDK\\DTOs\\Product\\TypeChangePlainEnumValueOrderAction',
        'removeAttributeDefinition' => 'CommercetoolsSDK\\DTOs\\Product\\TypeRemoveAttributeDefinitionAction',
        'removeEnumValues' => 'CommercetoolsSDK\\DTOs\\Product\\TypeRemoveEnumValuesAction',
        'setInputTip' => 'CommercetoolsSDK\\DTOs\\Product\\TypeSetInputTipAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Product\\TypeSetKeyAction',
        'setSavedToLineItem' => 'CommercetoolsSDK\\DTOs\\Product\\TypeSetSavedToLineItemAction',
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
