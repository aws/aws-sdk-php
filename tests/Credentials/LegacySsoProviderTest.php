<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Credentials;

use Aws\Core\Credentials\DefaultCredentialChain;
use Aws\Core\Credentials\Provider\LegacySsoProvider;
use Aws\Services\Sso\SsoClient;
use Aws\Tests\Credentials\Utils\FakeExpiringSsoPortalClient;
use Aws\Tests\Credentials\Utils\FakeSsoPortalClient;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityResolverInterface;

final class LegacySsoProviderTest extends TestCase
{
    public function testSetupRegistersResolverForRecognizedLegacySsoProfile(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents($dir . '/config', <<<CFG
[profile default]
sso_account_id = 123456789012
CFG);

        $provider = new LegacySsoProvider(cacheDirectory: $dir . '/sso-cache');
        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup([
            'aws.configFilePath' => $dir . '/config',
            'aws.sharedCredentialsFilePath' => $dir . '/credentials',
        ]);
        $setup->setCurrentProvider($provider);
        $profileFile = \Aws\Core\Credentials\AwsConfigFile::fromFiles($dir . '/credentials', $dir . '/config');
        $setup->setProperty('aws.profileFile', $profileFile);
        $setup->setProperty('aws.profile', $profileFile->getProfile('default'));

        $provider->setup($setup);

        $this->assertCount(1, $setup->registrations());
    }

    public function testResolveIdentityUsesLegacyTokenCacheAndSsoClient(): void
    {
        $factoryCalls = [];
        $requests = [];
        $provider = $this->providerForConfig(
            config: <<<CFG
[profile default]
sso_account_id = 123456789012
sso_role_name = SampleRole
sso_region = us-east-1
sso_start_url = https://example.awsapps.com/start
CFG,
            startUrl: 'https://example.awsapps.com/start',
            token: 'ACCESS-TOKEN',
            expiresAt: gmdate('c', time() + 3600),
            factory: static function (string $region) use (&$factoryCalls, &$requests): object {
                $factoryCalls[] = [$region];
                return new FakeSsoPortalClient(
                    'SSOACCESS',
                    'SSOSECRET',
                    'SSOTOKEN',
                    requests: $requests
                );
            },
        );

        $identity = $provider->resolveIdentity()->unwrap();

        $this->assertSame('SSOACCESS', $identity->getAccessKeyId());
        $this->assertSame('SSOSECRET', $identity->getSecretAccessKey());
        $this->assertSame('SSOTOKEN', $identity->getSessionToken());
        $this->assertSame('123456789012', $identity->getAccountId());
        $this->assertSame([['us-east-1']], $factoryCalls);
        $this->assertCount(1, $requests);
        $this->assertSame('SampleRole', $requests[0]->roleName);
        $this->assertSame('123456789012', $requests[0]->accountId);
        $this->assertSame('ACCESS-TOKEN', $requests[0]->accessToken);
    }

    public function testResolveIdentityRereadsLegacyTokenWhenCachedAwsCredentialsNeedRefresh(): void
    {
        $requests = [];
        [$resolver, $cacheDir, $tokenPath] = $this->providerWithCacheArtifacts(
            config: <<<CFG
[profile default]
sso_account_id = 123456789012
sso_role_name = SampleRole
sso_region = us-east-1
sso_start_url = https://example.awsapps.com/start
CFG,
            startUrl: 'https://example.awsapps.com/start',
            token: 'TOKEN-A',
            expiresAt: gmdate('c', time() + 3600),
            factory: static function (string $region) use (&$requests): object {
                return new FakeExpiringSsoPortalClient($requests);
            },
        );

        $first = $resolver->resolveIdentity()->unwrap();
        $this->assertSame('FIRST', $first->getAccessKeyId());

        file_put_contents($tokenPath, json_encode([
            'accessToken' => 'TOKEN-B',
            'expiresAt' => gmdate('c', time() + 3600),
            'region' => 'us-east-1',
            'startUrl' => 'https://example.awsapps.com/start',
        ], JSON_THROW_ON_ERROR));

        $second = $resolver->resolveIdentity()->unwrap();
        $this->assertSame('SECOND', $second->getAccessKeyId());
        $this->assertCount(2, $requests);
        $this->assertSame('TOKEN-A', $requests[0]->accessToken);
        $this->assertSame('TOKEN-B', $requests[1]->accessToken);
    }

    public function testResolveIdentityRejectsIncompleteRecognizedLegacyProfile(): void
    {
        $provider = $this->providerForConfig(
            config: <<<CFG
[profile default]
sso_account_id = 123456789012
CFG,
            startUrl: 'https://example.awsapps.com/start',
            token: 'ACCESS-TOKEN',
            expiresAt: gmdate('c', time() + 3600),
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Legacy SSO profile default is invalid: missing sso_start_url, sso_region, sso_role_name');

        $provider->resolveIdentity()->unwrap();
    }

    public function testResolveIdentityRejectsExpiredLegacyToken(): void
    {
        $provider = $this->providerForConfig(
            config: <<<CFG
[profile default]
sso_account_id = 123456789012
sso_role_name = SampleRole
sso_region = us-east-1
sso_start_url = https://example.awsapps.com/start
CFG,
            startUrl: 'https://example.awsapps.com/start',
            token: 'ACCESS-TOKEN',
            expiresAt: gmdate('c', time() - 60),
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('aws sso login');

        $provider->resolveIdentity()->unwrap();
    }

    public function testDefaultSsoClientNeverBuildsTheDefaultCredentialChain(): void
    {
        $provider = new LegacySsoProvider();
        $client = (new \ReflectionMethod($provider, 'getSsoClient'))->invoke($provider, 'us-east-1');

        $this->assertInstanceOf(SsoClient::class, $client);
        $credentials = $client->getConfig()->credentials;
        $this->assertInstanceOf(DefaultCredentialChain::class, $credentials);
        $this->assertNull((new \ReflectionProperty($credentials, 'chain'))->getValue($credentials));
    }

    /**
     * @param null|callable(string):object $factory
     * @return array{0: IdentityResolverInterface<AwsCredentialsIdentityInterface>, 1: string, 2: string}
     */
    private function providerWithCacheArtifacts(
        string $config,
        string $startUrl,
        string $token,
        string $expiresAt,
        ?callable $factory = null,
    ): array
    {
        $dir = $this->makeTempDir();
        $cacheDir = $dir . '/sso-cache';
        mkdir($cacheDir, 0777, true);
        file_put_contents($dir . '/config', $config);

        $tokenPath = $cacheDir . '/' . sha1($startUrl) . '.json';
        file_put_contents($tokenPath, json_encode([
            'accessToken' => $token,
            'expiresAt' => $expiresAt,
            'region' => 'us-east-1',
            'startUrl' => $startUrl,
        ], JSON_THROW_ON_ERROR));

        $provider = new LegacySsoProvider($factory, cacheDirectory: $cacheDir);
        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup([
            'aws.configFilePath' => $dir . '/config',
            'aws.sharedCredentialsFilePath' => $dir . '/credentials',
        ]);
        $setup->setCurrentProvider($provider);
        $profileFile = \Aws\Core\Credentials\AwsConfigFile::fromFiles($dir . '/credentials', $dir . '/config');
        $setup->setProperty('aws.profileFile', $profileFile);
        $setup->setProperty('aws.profile', $profileFile->getProfile('default'));
        $provider->setup($setup);

        return [
            $setup->registrations()[0]['resolver'],
            $cacheDir,
            $tokenPath
        ];
    }

    /**
     * @param null|callable(string):object $factory
     * @return IdentityResolverInterface<AwsCredentialsIdentityInterface>
     */
    private function providerForConfig(
        string $config,
        string $startUrl,
        string $token,
        string $expiresAt,
        ?callable $factory = null,
    ): IdentityResolverInterface
    {
        return $this->providerWithCacheArtifacts($config, $startUrl, $token, $expiresAt, $factory)[0];
    }

    private function makeTempDir(): string
    {
        $dir = sys_get_temp_dir() . '/aws-legacy-sso-test-' . bin2hex(random_bytes(6));
        mkdir($dir, 0777, true);
        return $dir;
    }
}
