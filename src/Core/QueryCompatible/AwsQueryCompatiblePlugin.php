<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\QueryCompatible;

use Smithy\Client\AbstractClientConfig;
use Smithy\Client\Plugin\AbstractPlugin;
use Smithy\Protocol\Aws\AwsJson1_0Protocol;

/**
 * Register {@see AwsQueryCompatibleInterceptor} for a service with the
 * `aws.protocols#awsQueryCompatible` trait that uses the AWS JSON 1.0
 * protocol.
 *
 * AWS clients install this plugin before the standard retry plugin, so the
 * retry strategy classifies errors with the query error code and fault.
 * Configs for other services pass through unchanged.
 */
final class AwsQueryCompatiblePlugin extends AbstractPlugin
{
    private const QUERY_COMPATIBLE = 'aws.protocols#awsQueryCompatible';

    private static ?self $instance = null;

    private function __construct() {}

    /**
     * Access the shared plugin.
     */
    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    /** @inheritDoc */
    public function configure(AbstractClientConfig $config): AbstractClientConfig
    {
        $traits = $config->service?->getSchema()->getTraitsById() ?? [];
        if (!\array_key_exists(self::QUERY_COMPATIBLE, $traits)
            || $config->getProtocol()->getId() !== AwsJson1_0Protocol::ID
            || $config->interceptorChain->contains(
                AwsQueryCompatibleInterceptor::class
            )
        ) {
            return $config;
        }

        return $config->withInterceptor(
            AwsQueryCompatibleInterceptor::instance()
        );
    }
}
