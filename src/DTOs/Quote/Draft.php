<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'stagedQuote',
        'stagedQuoteVersion',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * User-defined unique identifier for the Quote.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\StagedQuoteResourceIdentifier $stagedQuote;
    /**
     * Whether the `stagedQuoteState` of the referenced [StagedQuote](ctp:api:type:StagedQuote) will be set to `Sent`.
     */
    public bool $stagedQuoteStateToSent;
    /**
     * Current version of the StagedQuote.
     * Format: int64
     */
    public int $stagedQuoteVersion;
    public \CommercetoolsSDK\DTOs\State\Reference $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'stagedQuoteStateToSent' => is_bool($value) ? $this->stagedQuoteStateToSent = $value : parent::assignMember($name, $value),
            'stagedQuoteVersion' => is_int($value) ? $this->stagedQuoteVersion = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
