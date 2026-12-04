<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'CategoryAddAssetAction' => 'CommercetoolsSDK\\DTOs\\Category\\AddAssetAction',
        'CategoryAddStoreAction' => 'CommercetoolsSDK\\DTOs\\Category\\AddStoreAction',
        'CategoryAddStoreWithDescendantsAction' => 'CommercetoolsSDK\\DTOs\\Category\\AddStoreWithDescendantsAction',
        'CategoryChangeAssetNameAction' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeAssetNameAction',
        'CategoryChangeAssetOrderAction' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeAssetOrderAction',
        'CategoryChangeNameAction' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeNameAction',
        'CategoryChangeOrderHintAction' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeOrderHintAction',
        'CategoryChangeParentAction' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeParentAction',
        'CategoryChangeSlugAction' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeSlugAction',
        'CategoryRemoveAssetAction' => 'CommercetoolsSDK\\DTOs\\Category\\RemoveAssetAction',
        'CategoryRemoveStoreAction' => 'CommercetoolsSDK\\DTOs\\Category\\RemoveStoreAction',
        'CategoryRemoveStoreWithDescendantsAction' => 'CommercetoolsSDK\\DTOs\\Category\\RemoveStoreWithDescendantsAction',
        'CategorySetAssetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetCustomFieldAction',
        'CategorySetAssetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetCustomTypeAction',
        'CategorySetAssetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetDescriptionAction',
        'CategorySetAssetKeyAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetKeyAction',
        'CategorySetAssetSourcesAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetSourcesAction',
        'CategorySetAssetTagsAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetTagsAction',
        'CategorySetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetCustomFieldAction',
        'CategorySetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetCustomTypeAction',
        'CategorySetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetDescriptionAction',
        'CategorySetExternalIdAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetExternalIdAction',
        'CategorySetKeyAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetKeyAction',
        'CategorySetMetaDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetMetaDescriptionAction',
        'CategorySetMetaKeywordsAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetMetaKeywordsAction',
        'CategorySetMetaTitleAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetMetaTitleAction',
        'CategorySetStoresAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetStoresAction',
        'CategorySetStoresWithDescendantsAction' => 'CommercetoolsSDK\\DTOs\\Category\\SetStoresWithDescendantsAction',
        'addAsset' => 'CommercetoolsSDK\\DTOs\\Category\\AddAssetAction',
        'addStore' => 'CommercetoolsSDK\\DTOs\\Category\\AddStoreAction',
        'addStoreWithDescendants' => 'CommercetoolsSDK\\DTOs\\Category\\AddStoreWithDescendantsAction',
        'changeAssetName' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeAssetNameAction',
        'changeAssetOrder' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeAssetOrderAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeNameAction',
        'changeOrderHint' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeOrderHintAction',
        'changeParent' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeParentAction',
        'changeSlug' => 'CommercetoolsSDK\\DTOs\\Category\\ChangeSlugAction',
        'removeAsset' => 'CommercetoolsSDK\\DTOs\\Category\\RemoveAssetAction',
        'removeStore' => 'CommercetoolsSDK\\DTOs\\Category\\RemoveStoreAction',
        'removeStoreWithDescendants' => 'CommercetoolsSDK\\DTOs\\Category\\RemoveStoreWithDescendantsAction',
        'setAssetCustomField' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetCustomFieldAction',
        'setAssetCustomType' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetCustomTypeAction',
        'setAssetDescription' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetDescriptionAction',
        'setAssetKey' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetKeyAction',
        'setAssetSources' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetSourcesAction',
        'setAssetTags' => 'CommercetoolsSDK\\DTOs\\Category\\SetAssetTagsAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Category\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Category\\SetCustomTypeAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\Category\\SetDescriptionAction',
        'setExternalId' => 'CommercetoolsSDK\\DTOs\\Category\\SetExternalIdAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Category\\SetKeyAction',
        'setMetaDescription' => 'CommercetoolsSDK\\DTOs\\Category\\SetMetaDescriptionAction',
        'setMetaKeywords' => 'CommercetoolsSDK\\DTOs\\Category\\SetMetaKeywordsAction',
        'setMetaTitle' => 'CommercetoolsSDK\\DTOs\\Category\\SetMetaTitleAction',
        'setStores' => 'CommercetoolsSDK\\DTOs\\Category\\SetStoresAction',
        'setStoresWithDescendants' => 'CommercetoolsSDK\\DTOs\\Category\\SetStoresWithDescendantsAction',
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
