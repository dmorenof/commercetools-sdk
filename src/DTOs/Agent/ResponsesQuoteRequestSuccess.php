<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Agent;

final class ResponsesQuoteRequestSuccess extends \CommercetoolsSDK\DTOs\Agent\ResponsesSuccess
{
    public const array REQUIRED_FIELDS = [
        'cartId',
        'entity',
        'entityType',
        'threadId',
    ];

    protected const array VALIDATION = [
        'warnings' => [
            'minItems' => 1,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `id` of the underlying [Cart](ctp:api:type:Cart).
     */
    public string $cartId;
    public \CommercetoolsSDK\DTOs\Quote\Request $entity;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cartId' => is_string($value) ? $this->cartId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
