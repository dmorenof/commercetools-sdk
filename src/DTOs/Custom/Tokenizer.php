<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

final class Tokenizer extends \CommercetoolsSDK\DTOs\SuggestTokenizer
{
    public const array REQUIRED_FIELDS = [
        'inputs',
        'type',
    ];

    /**
     * Contains custom tokens.
     */
    public \CommercetoolsSDK\Collections\StringCollection $inputs;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'inputs' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->inputs = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
