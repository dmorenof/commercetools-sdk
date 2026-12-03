<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

final class DefinitionAlreadyExistsError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'conflictingAttributeName',
        'conflictingProductTypeId',
        'conflictingProductTypeName',
        'message',
    ];

    /**
     * Name of the conflicting Attribute.
     */
    public string $conflictingAttributeName;
    /**
     * Unique identifier of the Product Type containing the conflicting name.
     */
    public string $conflictingProductTypeId;
    /**
     * Name of the Product Type containing the conflicting name.
     */
    public string $conflictingProductTypeName;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'conflictingAttributeName' => is_string($value) ? $this->conflictingAttributeName = $value : parent::assignMember($name, $value),
            'conflictingProductTypeId' => is_string($value) ? $this->conflictingProductTypeId = $value : parent::assignMember($name, $value),
            'conflictingProductTypeName' => is_string($value) ? $this->conflictingProductTypeName = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
