<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Services\S3;

use Aws\Core\Services\S3\Plugin\{
    S3AddressingPlugin,
    S3ErrorPlugin,
    S3ResponsePlugin,
    S3UseArnRegionPlugin
};
use Smithy\Client\Plugin\PluginInterface;

/**
 * Build the plugin list every S3 client installs.
 *
 * Generated S3 clients and the AWS dynamic client call this class, so both
 * run the same S3 plugins in the same order.
 *
 * @internal
 */
final class S3DefaultPlugins
{
    private function __construct() {}

    /**
     * Return the S3 plugins in the order a client installs them.
     *
     * @param bool $forcePathStyle Address buckets in the URL path.
     * @param bool $accelerate Use S3 Transfer Acceleration.
     * @param bool|null $useArnRegion Send ARN requests to the ARN's region,
     *     or null to read the environment and shared config.
     *
     * @return list<PluginInterface>
     */
    public static function create(
        bool $forcePathStyle = false,
        bool $accelerate = false,
        ?bool $useArnRegion = null
    ): array
    {
        return [
            new S3ErrorPlugin(),
            new S3ResponsePlugin(),
            new S3AddressingPlugin($forcePathStyle, $accelerate),
            new S3UseArnRegionPlugin($useArnRegion)
        ];
    }
}
