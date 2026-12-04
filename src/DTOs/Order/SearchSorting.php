<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchSorting extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'field',
    ];

    public string $field;
    public \CommercetoolsSDK\DTOs\Order\SearchQuery $filter;
    public string $language;
    public \CommercetoolsSDK\Enums\Order\SearchSortMode $mode;
    public \CommercetoolsSDK\Enums\Order\SearchSortOrder $order;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            'language' => is_string($value) ? $this->language = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = \CommercetoolsSDK\Enums\Order\SearchSortMode::from($value) : parent::assignMember($name, $value),
            'order' => is_string($value) ? $this->order = \CommercetoolsSDK\Enums\Order\SearchSortOrder::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
