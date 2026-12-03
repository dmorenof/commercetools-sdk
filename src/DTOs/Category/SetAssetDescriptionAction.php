<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class SetAssetDescriptionAction extends \CommercetoolsSDK\DTOs\Category\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. Either `assetId` or `assetKey` is required.
     */
    public string $assetId;
    /**
     * New value to set. Either `assetId` or `assetKey` is required.
     */
    public string $assetKey;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetId' => is_string($value) ? $this->assetId = $value : parent::assignMember($name, $value),
            'assetKey' => is_string($value) ? $this->assetKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
