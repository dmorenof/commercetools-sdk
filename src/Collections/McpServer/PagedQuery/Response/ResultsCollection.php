<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\McpServer\PagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\McpServer> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\McpServer::class;
}
