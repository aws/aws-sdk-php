<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Services\S3\Plugin;

use Aws\Core\Services\S3\Interceptor\S3ListEncodingInterceptor;
use Aws\Core\Services\S3\Interceptor\S3LocationConstraintInterceptor;
use Aws\Core\Services\S3\Plugin\S3ResponsePlugin;
use Aws\Tests\Services\S3\Utils\S3TestClient;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Smithy\Client\Plugin\PluginCollection;

#[CoversClass(S3ResponsePlugin::class)]
final class S3ResponsePluginTest extends TestCase
{
    public function testRegistersBothInterceptorsOnce(): void
    {
        $plugin = new S3ResponsePlugin();
        $config = S3TestClient::forModel()->getConfig();
        $config = $plugin->configure($plugin->configure($config));

        self::assertTrue(
            $config->interceptorChain->contains(S3LocationConstraintInterceptor::class)
        );
        self::assertTrue(
            $config->interceptorChain->contains(S3ListEncodingInterceptor::class)
        );
        self::assertSame($config, $plugin->configure($config));
    }

    public function testClientAppliesThePlugin(): void
    {
        $client = S3TestClient::forModel(
            new PluginCollection(new S3ResponsePlugin())
        );

        self::assertTrue(
            $client->getConfig()->interceptorChain->contains(S3LocationConstraintInterceptor::class)
        );
        self::assertTrue(
            $client->getConfig()->interceptorChain->contains(S3ListEncodingInterceptor::class)
        );
    }
}
