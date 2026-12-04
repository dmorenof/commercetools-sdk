<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

class SelectionUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'ProductSelectionAddProductAction' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionAddProductAction',
        'ProductSelectionChangeNameAction' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionChangeNameAction',
        'ProductSelectionExcludeProductAction' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionExcludeProductAction',
        'ProductSelectionRemoveProductAction' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionRemoveProductAction',
        'ProductSelectionSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionSetCustomFieldAction',
        'ProductSelectionSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionSetCustomTypeAction',
        'ProductSelectionSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionSetKeyAction',
        'ProductSelectionSetVariantExclusionAction' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionSetVariantExclusionAction',
        'ProductSelectionSetVariantSelectionAction' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionSetVariantSelectionAction',
        'addProduct' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionAddProductAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionChangeNameAction',
        'excludeProduct' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionExcludeProductAction',
        'removeProduct' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionRemoveProductAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionSetCustomTypeAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionSetKeyAction',
        'setVariantExclusion' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionSetVariantExclusionAction',
        'setVariantSelection' => 'CommercetoolsSDK\\DTOs\\Product\\SelectionSetVariantSelectionAction',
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
