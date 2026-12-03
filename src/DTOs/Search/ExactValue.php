<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class ExactValue extends \CommercetoolsSDK\DTOs\Search\QueryExpressionValue
{
    public const array REQUIRED_FIELDS = [
        'field',
    ];

    public bool $caseInsensitive;
    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $language;
    public mixed $value;
    /**
     * @var list<mixed>
     */
    public array $values;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'caseInsensitive' => is_bool($value) ? $this->caseInsensitive = $value : parent::assignMember($name, $value),
            'language' => is_string($value) ? $this->language = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
