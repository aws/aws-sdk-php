<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\QueryCompatible\Utils;

use Aws\Core\Client\AwsDynamicClient;
use Aws\Tests\Utils\Http\MockHttpClient;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Client\Retry\{
    NoRetryStrategy,
    RetryStrategyInterface
};
use Smithy\Core\Model\SmithyModel;

/**
 * Build a queue service model and dynamic client for query-compatible tests.
 */
final class QueryCompatibleTestModel
{
    public const SERVICE_ID = 'example#QueueService';

    private const MODEL = __DIR__ . '/../fixtures/query-compatible-model.json';

    private const TRAIT = 'aws.protocols#awsQueryCompatible';

    private const AWS_JSON_1_0 = 'aws.protocols#awsJson1_0';

    private function __construct() {}

    /**
     * Load the queue service model.
     *
     * `$protocolId` replaces the awsJson1_0 protocol trait. `$queryCompatible`
     * controls the `aws.protocols#awsQueryCompatible` service trait.
     */
    public static function load(
        string $protocolId = self::AWS_JSON_1_0,
        bool $queryCompatible = true
    ): SmithyModel
    {
        $json = \file_get_contents(self::MODEL);
        if ($json === false) {
            throw new \RuntimeException('Unable to read ' . self::MODEL);
        }
        $model = \json_decode($json, true, flags: \JSON_THROW_ON_ERROR);
        if (!\is_array($model)
            || !\is_array($model['shapes'][self::SERVICE_ID]['traits'] ?? null)
        ) {
            throw new \RuntimeException('Malformed ' . self::MODEL);
        }

        $traits = $model['shapes'][self::SERVICE_ID]['traits'];
        unset($traits[self::AWS_JSON_1_0]);
        $traits[$protocolId] = [];
        if (!$queryCompatible) {
            unset($traits[self::TRAIT]);
        }
        $model['shapes'][self::SERVICE_ID]['traits'] = $traits;

        return SmithyModel::fromArray($model);
    }

    /**
     * Create a dynamic client for the queue service.
     *
     * The client uses `$retryStrategy`, or makes one attempt when it is null.
     */
    public static function client(
        MockHttpClient $http = new MockHttpClient(),
        string $protocolId = self::AWS_JSON_1_0,
        bool $queryCompatible = true,
        ?RetryStrategyInterface $retryStrategy = null
    ): AwsDynamicClient
    {
        return AwsDynamicClient::create(
            model: self::load($protocolId, $queryCompatible),
            httpClient: $http,
            endpoint: 'https://queue.us-east-1.amazonaws.com',
            retryStrategy: $retryStrategy ?? NoRetryStrategy::instance(),
            region: 'us-east-1',
            credentials: new AwsCredentials('AKID', 'SECRET')
        );
    }
}
