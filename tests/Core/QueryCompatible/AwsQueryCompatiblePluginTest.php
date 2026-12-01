<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\QueryCompatible;

use Aws\Core\QueryCompatible\{
    AwsQueryCompatibleInterceptor,
    AwsQueryCompatiblePlugin
};
use Aws\Tests\Core\QueryCompatible\Utils\QueryCompatibleTestModel;
use Aws\Tests\Utils\Http\MockHttpClient;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Smithy\Protocol\Aws\AwsJson1_1Protocol;

#[CoversClass(AwsQueryCompatiblePlugin::class)]
final class AwsQueryCompatiblePluginTest extends TestCase
{
    public function testReturnsASharedInstance(): void
    {
        self::assertSame(
            AwsQueryCompatiblePlugin::instance(),
            AwsQueryCompatiblePlugin::instance()
        );
    }

    public function testRegistersTheInterceptorOnceForQueryCompatibleServices(): void
    {
        $plugin = AwsQueryCompatiblePlugin::instance();
        $config = QueryCompatibleTestModel::client()->getConfig();
        $configured = $plugin->configure($config);

        self::assertTrue($configured->interceptorChain->contains(
            AwsQueryCompatibleInterceptor::class
        ));
        self::assertSame($configured, $plugin->configure($configured));
    }

    public function testLeavesServicesWithoutTheTraitUnchanged(): void
    {
        $config = QueryCompatibleTestModel::client(
            queryCompatible: false
        )->getConfig();

        self::assertSame(
            $config,
            AwsQueryCompatiblePlugin::instance()->configure($config)
        );
    }

    public function testLeavesOtherProtocolsUnchanged(): void
    {
        $config = QueryCompatibleTestModel::client(
            new MockHttpClient(),
            AwsJson1_1Protocol::ID
        )->getConfig();

        self::assertSame(
            $config,
            AwsQueryCompatiblePlugin::instance()->configure($config)
        );
    }
}
