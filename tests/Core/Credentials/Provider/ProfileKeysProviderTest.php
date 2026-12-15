<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials\Provider;

use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsCredentialSource;
use Aws\Core\Credentials\AwsProfile;
use Aws\Core\Credentials\Provider\ProfileKeysProvider;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\BearerToken;
use Smithy\Auth\ChainSetup;

final class ProfileKeysProviderTest extends TestCase
{
    public function testStaticKeysRegisterATerminalSnapshot(): void
    {
        $setup = $this->setupWith(new ProfileKeysProvider(), [
            'aws_access_key_id' => 'AKID',
            'aws_secret_access_key' => 'SECRET',
            'aws_account_id' => '123456789012',
        ]);

        $this->assertTrue($setup->isTerminal());
        $registration = $setup->registrations()[0];
        $this->assertSame('ProfileStaticKeys', $registration['metadata']->providerName);
        $this->assertSame(['n'], $registration['metadata']->featureIds);
        $identity = $registration['resolver']->resolveIdentity()->unwrap();
        $this->assertInstanceOf(AwsCredentialsIdentityInterface::class, $identity);
        $this->assertSame('AKID', $identity->getAccessKeyId());
        $this->assertNull($identity->getSessionToken());
        $this->assertSame('123456789012', $identity->getAccountId());
        $this->assertFalse($registration['resolver']->isInvalidationSupported());
    }

    public function testSessionKeysClaimAProfileWithASessionToken(): void
    {
        $values = [
            'aws_access_key_id' => 'AKID',
            'aws_secret_access_key' => 'SECRET',
            'aws_session_token' => 'TOKEN',
        ];

        $session = $this->setupWith(new ProfileKeysProvider(AwsCredentialSource::PROFILE_SESSION_KEYS), $values);
        $static = $this->setupWith(new ProfileKeysProvider(), $values);

        $this->assertSame('ProfileSessionKeys', $session->registrations()[0]['metadata']->providerName);
        $identity = $session->registrations()[0]['resolver']->resolveIdentity()->unwrap();
        $this->assertInstanceOf(AwsCredentialsIdentityInterface::class, $identity);
        $this->assertSame('TOKEN', $identity->getSessionToken());
        $this->assertSame([], $static->registrations());
    }

    public function testKeysDeferToAnAssumeRoleProfile(): void
    {
        $setup = $this->setupWith(new ProfileKeysProvider(), [
            'aws_access_key_id' => 'AKID',
            'aws_secret_access_key' => 'SECRET',
            'role_arn' => 'arn:aws:iam::123456789012:role/demo',
            'source_profile' => 'default',
        ]);

        $this->assertSame([], $setup->registrations());
    }

    public function testKeysDeferToAWebIdentityProfile(): void
    {
        $setup = $this->setupWith(new ProfileKeysProvider(AwsCredentialSource::PROFILE_SESSION_KEYS), [
            'aws_access_key_id' => 'AKID',
            'aws_secret_access_key' => 'SECRET',
            'aws_session_token' => 'TOKEN',
            'role_arn' => 'arn:aws:iam::123456789012:role/demo',
            'web_identity_token_file' => '/token',
        ]);

        $this->assertSame([], $setup->registrations());
    }

    public function testPartialKeysAndOtherIdentityTypesRegisterNothing(): void
    {
        $partial = $this->setupWith(new ProfileKeysProvider(), ['aws_access_key_id' => 'AKID']);

        $provider = new ProfileKeysProvider();
        $token = new ChainSetup([
            AwsCredentialChainContext::PROFILE => new AwsProfile('p', [
                'aws_access_key_id' => 'AKID',
                'aws_secret_access_key' => 'SECRET',
            ]),
        ]);
        $token->setCurrentProvider($provider);
        $provider->setup(BearerToken::class, $token);

        $this->assertSame([], $partial->registrations());
        $this->assertSame([], $token->registrations());
    }

    public function testRejectsANonKeysSlot(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new ProfileKeysProvider(AwsCredentialSource::PROFILE_ASSUME_ROLE);
    }

    /**
     * @param array<string, string> $values
     * @return ChainSetup
     */
    private function setupWith(ProfileKeysProvider $provider, array $values): ChainSetup
    {
        $setup = new ChainSetup([
            AwsCredentialChainContext::PROFILE => new AwsProfile('p', $values),
        ]);
        $setup->setCurrentProvider($provider);
        $provider->setup(AwsCredentialsIdentityInterface::class, $setup);

        return $setup;
    }
}
