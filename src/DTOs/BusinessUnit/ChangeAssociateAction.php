<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class ChangeAssociateAction extends \CommercetoolsSDK\DTOs\BusinessUnit\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'associate',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\AssociateDraft $associate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'associate' => $value instanceof \stdClass ? $this->associate = new \CommercetoolsSDK\DTOs\AssociateDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
