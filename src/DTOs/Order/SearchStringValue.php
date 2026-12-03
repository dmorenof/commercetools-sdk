<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchStringValue extends \CommercetoolsSDK\DTOs\Order\SearchQueryExpressionValue
{
    public const array REQUIRED_FIELDS = [
        'field',
        'value',
    ];

    protected const array VALIDATION = [
        'boost' => [
            'format' => 'int32',
        ],
    ];

    public bool $caseInsensitive;
    public string $language;
    public string $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'caseInsensitive' => is_bool($value) ? $this->caseInsensitive = $value : parent::assignMember($name, $value),
            'language' => is_string($value) ? $this->language = $value : parent::assignMember($name, $value),
            'value' => is_string($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
