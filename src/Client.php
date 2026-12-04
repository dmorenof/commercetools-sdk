<?php

declare(strict_types=1);

namespace CommercetoolsSDK;

class Client extends \SDKGenerator\Runtime\ApiClient
{
    protected const array SECURITY_SCHEMES = [
        'oauth_2_0' => [
            'type' => 'oauth2',
            'scheme' => null,
            'location' => null,
            'parameterName' => null,
        ],
    ];
    protected const array SERVERS = [
        [
            'url' => 'https://api.{region}.commercetools.com',
            'variables' => [
                'region' => [
                    'default' => 'us-central1.gcp',
                    'enum' => [
                        'us-central1.gcp',
                        'us-east-2.aws',
                        'europe-west1.gcp',
                        'eu-central-1.aws',
                        'australia-southeast1.gcp',
                    ],
                ],
            ],
        ],
    ];

    private static ?self $currentConnection = null;

    /** Replace the current connection using a snapshot of the configuration. */
    public static function configure(Configuration $configuration): void
    {
        self::$currentConnection = self::connect($configuration);
    }

    public static function current(): self
    {
        return self::$currentConnection ?? throw new \LogicException(
            'Configure the SDK with Client::configure(Configuration) first.',
        );
    }
}
