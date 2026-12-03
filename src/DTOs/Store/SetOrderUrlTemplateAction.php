<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class SetOrderUrlTemplateAction extends \CommercetoolsSDK\DTOs\Store\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. Must be an [RFC 6570](https://datatracker.ietf.org/doc/html/rfc6570) URI template containing the `orderId` variable.
     * If empty, any existing value is removed.
     */
    public string $orderUrlTemplate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'orderUrlTemplate' => is_string($value) ? $this->orderUrlTemplate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
