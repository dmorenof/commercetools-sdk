<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Subscription;

enum HealthStatus: string
{
    case ConfigurationError = 'ConfigurationError';
    case ConfigurationErrorDeliveryStopped = 'ConfigurationErrorDeliveryStopped';
    case Healthy = 'Healthy';
    case ManuallySuspended = 'ManuallySuspended';
    case TemporaryError = 'TemporaryError';
}
