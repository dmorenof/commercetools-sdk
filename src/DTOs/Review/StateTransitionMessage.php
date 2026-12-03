<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Review;

final class StateTransitionMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'force',
        'id',
        'lastModifiedAt',
        'newIncludedInStatistics',
        'newState',
        'oldIncludedInStatistics',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Whether [State](ctp:api:type:State) transition validations were turned off during the [Transition State](ctp:api:type:ReviewTransitionStateAction) update action.
     */
    public bool $force;
    /**
     * Whether the new [Review](ctp:api:type:Review) was taken into account in the rating statistics of the target after the state transition.
     */
    public bool $newIncludedInStatistics;
    public \CommercetoolsSDK\DTOs\State\Reference $newState;
    /**
     * Whether the old [Review](ctp:api:type:Review) was taken into account in the rating statistics of the target before the state transition.
     */
    public bool $oldIncludedInStatistics;
    public \CommercetoolsSDK\DTOs\State\Reference $oldState;
    public \CommercetoolsSDK\DTOs\Reference $target;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'force' => is_bool($value) ? $this->force = $value : parent::assignMember($name, $value),
            'newIncludedInStatistics' => is_bool($value) ? $this->newIncludedInStatistics = $value : parent::assignMember($name, $value),
            'oldIncludedInStatistics' => is_bool($value) ? $this->oldIncludedInStatistics = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
