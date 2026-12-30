<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\RecursionDetection;

use Aws\Core\Client\AbstractAwsClientConfig;
use Smithy\Client\AbstractClientConfig;
use Smithy\Client\Plugin\AbstractPlugin;

/**
 * Install the {@see RecursionDetectionInterceptor} for AWS clients.
 */
final class RecursionDetectionPlugin extends AbstractPlugin
{
    private static ?self $instance = null;

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    private function __construct() {}

    /** @inheritDoc */
    public function configure(AbstractClientConfig $config): AbstractClientConfig
    {
        if (!$config instanceof AbstractAwsClientConfig
            || $config->interceptorChain->contains(
                RecursionDetectionInterceptor::class
            )
        ) {
            return $config;
        }

        return $config->withInterceptor(
            RecursionDetectionInterceptor::instance()
        );
    }
}
