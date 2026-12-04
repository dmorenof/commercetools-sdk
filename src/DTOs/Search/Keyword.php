<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class Keyword extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'text',
    ];

    public \CommercetoolsSDK\DTOs\SuggestTokenizer $suggestTokenizer;
    /**
     * Text to return in the [SuggestionResult](ctp:api:type:SuggestionResult).
     */
    public string $text;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'suggestTokenizer' => $value instanceof \stdClass ? $this->suggestTokenizer = new \CommercetoolsSDK\DTOs\SuggestTokenizer($value) : parent::assignMember($name, $value),
            'text' => is_string($value) ? $this->text = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
