<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials;

use Aws\Core\Credentials\DefaultCredentialChain;
use Aws\Tests\Core\Credentials\Utils\RecordingChain;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;

#[CoversClass(DefaultCredentialChain::class)]
final class DefaultCredentialChainTest extends TestCase
{
    public function testConstructionDoesNotBuildTheChain(): void
    {
        $builds = 0;
        $lazy = new DefaultCredentialChain(
            function () use (&$builds): RecordingChain {
                $builds++;

                return new RecordingChain(new AwsCredentials('AKIA', 'secret'));
            }
        );

        $this->assertInstanceOf(DefaultCredentialChain::class, $lazy);
        $this->assertSame(0, $builds);
    }

    public function testFirstResolveBuildsTheChainOnceAndReusesIt(): void
    {
        $builds = 0;
        $chain = new RecordingChain(new AwsCredentials('AKIA', 'secret'));
        $lazy = new DefaultCredentialChain(
            function () use (&$builds, $chain): RecordingChain {
                $builds++;

                return $chain;
            }
        );

        $first = $lazy->resolveIdentity();
        $second = $lazy->resolveIdentity();

        $this->assertSame(1, $builds);
        $this->assertSame(2, $chain->resolveCalls);
        $this->assertSame($chain->credentials, $first->identity);
        $this->assertSame($chain->credentials, $second->identity);
    }

    public function testMetadataAndInvalidateDoNotBuildTheChain(): void
    {
        $builds = 0;
        $lazy = new DefaultCredentialChain(
            function () use (&$builds): RecordingChain {
                $builds++;

                return new RecordingChain(new AwsCredentials('AKIA', 'secret'));
            }
        );

        $lazy->invalidate(new AwsCredentials('AKIA', 'secret'));

        $this->assertNull($lazy->getLastResolvedMetadata());
        $this->assertSame(0, $builds);
    }

    public function testInvalidateAndMetadataForwardToTheBuiltChain(): void
    {
        $credentials = new AwsCredentials('AKIA', 'secret');
        $chain = new RecordingChain($credentials);
        $lazy = new DefaultCredentialChain(static fn(): RecordingChain => $chain);
        $lazy->resolveIdentity();

        $lazy->invalidate($credentials);

        $this->assertSame([$credentials], $chain->invalidated);
        $this->assertSame($chain->metadata, $lazy->getLastResolvedMetadata());
    }

    public function testIdentityTypeAndInvalidationSupportComeFromTheChain(): void
    {
        $lazy = new DefaultCredentialChain(
            static fn(): RecordingChain => new RecordingChain(new AwsCredentials('AKIA', 'secret'))
        );

        $this->assertSame(AwsCredentialsIdentityInterface::class, $lazy->identityType());
        $this->assertTrue($lazy->isInvalidationSupported());
    }
}
