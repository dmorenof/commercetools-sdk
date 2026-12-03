<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class ChangeQuoteStateAction extends \CommercetoolsSDK\DTOs\Quote\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'quoteState',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\Quote\State $quoteState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'quoteState' => is_string($value) ? $this->quoteState = \CommercetoolsSDK\Enums\Quote\State::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
