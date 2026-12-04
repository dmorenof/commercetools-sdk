<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StagedQuoteDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'quoteRequest',
        'quoteRequestVersion',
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
     * User-defined unique identifier for the StagedQuote.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Quote\RequestResourceIdentifier $quoteRequest;
    /**
     * Whether the `quoteRequestState` of the referenced [QuoteRequest](ctp:api:type:QuoteRequest) will be set to `Accepted`.
     */
    public bool $quoteRequestStateToAccepted;
    /**
     * Current version of the QuoteRequest.
     * Format: int64
     */
    public int $quoteRequestVersion;
    public \CommercetoolsSDK\DTOs\State\Reference $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'quoteRequestStateToAccepted' => is_bool($value) ? $this->quoteRequestStateToAccepted = $value : parent::assignMember($name, $value),
            'quoteRequestVersion' => is_int($value) ? $this->quoteRequestVersion = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
