<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Services\S3;

use Aws\Core\Services\S3\Plugin\{
    S3AddressingPlugin,
    S3ErrorPlugin,
    S3ResponsePlugin,
    S3UseArnRegionPlugin
};
use Aws\Core\Services\S3\S3DefaultPlugins;
use Aws\Tests\Services\S3\Utils\S3TestClient;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Smithy\Client\AbstractClientConfig;

#[CoversClass(S3DefaultPlugins::class)]
final class S3DefaultPluginsTest extends TestCase
{
    public function testReturnsTheS3PluginsInOrder(): void
    {
        $plugins = S3DefaultPlugins::create();

        self::assertCount(4, $plugins);
        self::assertInstanceOf(S3ErrorPlugin::class, $plugins[0]);
        self::assertInstanceOf(S3ResponsePlugin::class, $plugins[1]);
        self::assertInstanceOf(S3AddressingPlugin::class, $plugins[2]);
        self::assertInstanceOf(S3UseArnRegionPlugin::class, $plugins[3]);
    }

    public function testPassesTheAddressingFlagsToTheAddressingPlugin(): void
    {
        $plugins = S3DefaultPlugins::create(
            forcePathStyle: true,
            accelerate: true
        );

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Path-style addressing cannot be used with S3 Accelerate.'
        );
        $plugins[2]->configure($this->config());
    }

    public function testAcceptsEitherAddressingFlagAlone(): void
    {
        foreach ([[true, false], [false, true], [false, false]] as [$path, $accelerate]) {
            $plugins = S3DefaultPlugins::create($path, $accelerate);
            $config = $this->config();

            self::assertSame($config, $plugins[2]->configure($config));
        }
    }

    public function testPassesTheExplicitArnRegionToTheArnRegionPlugin(): void
    {
        $explicit = new S3UseArnRegionPlugin(true);
        $plugins = S3DefaultPlugins::create(useArnRegion: true);
        $config = $this->config();

        self::assertEquals($explicit, $plugins[3]);
        self::assertNotEquals(
            S3DefaultPlugins::create()[3],
            $plugins[3]
        );
        self::assertSame($config, $plugins[3]->configure($config));
    }

    private function config(): AbstractClientConfig
    {
        return S3TestClient::forModel()->getConfig();
    }
}
