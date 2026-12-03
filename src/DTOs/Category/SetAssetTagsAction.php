<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class SetAssetTagsAction extends \CommercetoolsSDK\DTOs\Category\UpdateAction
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
    /**
     * Keywords for categorizing and organizing Assets.
     */
    public \CommercetoolsSDK\Collections\StringCollection $tags;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetId' => is_string($value) ? $this->assetId = $value : parent::assignMember($name, $value),
            'assetKey' => is_string($value) ? $this->assetKey = $value : parent::assignMember($name, $value),
            'tags' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->tags = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
