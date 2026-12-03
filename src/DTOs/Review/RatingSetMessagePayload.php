<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Review;

final class RatingSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'includedInStatistics',
        'type',
    ];

    /**
     * Whether the [Review](ctp:api:type:Review) was taken into account in the ratings statistics of the target.
     */
    public bool $includedInStatistics;
    /**
     * The `rating` of the [Review](ctp:api:type:Review) after the [Set Rating](ctp:api:type:ReviewSetRatingAction) update action.
     */
    public float $newRating;
    /**
     * The `rating` of the [Review](ctp:api:type:Review) before the [Set Rating](ctp:api:type:ReviewSetRatingAction) update action.
     */
    public float $oldRating;
    public \CommercetoolsSDK\DTOs\Reference $target;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'includedInStatistics' => is_bool($value) ? $this->includedInStatistics = $value : parent::assignMember($name, $value),
            'newRating' => is_float($value) ? $this->newRating = $value : parent::assignMember($name, $value),
            'oldRating' => is_float($value) ? $this->oldRating = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
