<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Subscription extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'changes',
        'createdAt',
        'destination',
        'events',
        'format',
        'id',
        'lastModifiedAt',
        'messages',
        'status',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Changes subscribed to.
     */
    public \CommercetoolsSDK\Collections\Subscription\ChangesCollection $changes;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Destination $destination;
    /**
     * Events subscribed to.
     */
    public \CommercetoolsSDK\Collections\Subscription\EventsCollection $events;
    public \CommercetoolsSDK\DTOs\Delivery\Format $format;
    /**
     * User-defined unique identifier of the Subscription.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Messages subscribed to.
     */
    public \CommercetoolsSDK\Collections\Subscription\MessagesCollection $messages;
    public \CommercetoolsSDK\Enums\Subscription\HealthStatus $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'changes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->changes = new \CommercetoolsSDK\Collections\Subscription\ChangesCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ChangeSubscription::class)) : parent::assignMember($name, $value),
            'events' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->events = new \CommercetoolsSDK\Collections\Subscription\EventsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Event\Subscription::class)) : parent::assignMember($name, $value),
            'format' => $value instanceof \stdClass ? $this->format = new \CommercetoolsSDK\DTOs\Delivery\Format($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'messages' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->messages = new \CommercetoolsSDK\Collections\Subscription\MessagesCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Message\Subscription::class)) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\Subscription\HealthStatus::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
