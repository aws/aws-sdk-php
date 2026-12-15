<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Credentials;

use Aws\Core\Credentials\DefaultCredentialChain;
use Aws\Core\Credentials\Provider\SsoSessionProvider;
use Aws\Services\Sso\SsoClient;
use Aws\Services\SsoOidc\SsoOidcClient;
use Aws\Tests\Credentials\Utils\FakeSsoOidcClient;
use Aws\Tests\Credentials\Utils\FakeSsoPortalClient;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityResolverInterface;

final class SsoSessionProviderTest extends TestCase
{
    public function testResolveIdentityUsesSessionTokenCacheAndSsoClient(): void
    {
        $factoryCalls = [];
        $requests = [];
        $provider = $this->providerForConfig(
            config: <<<CFG
[profile default]
sso_session = dev
sso_account_id = 123456789012
sso_role_name = SampleRole

[sso-session dev]
sso_region = us-east-1
sso_start_url = https://example.awsapps.com/start
CFG,
            sessionName: 'dev',
            tokenJson: [
                'accessToken' => 'ACCESS-TOKEN',
                'expiresAt' => gmdate('c', time() + 3600),
            ],
            ssoFactory: static function (string $region) use (&$factoryCalls, &$requests): object {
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

    public function testResolveIdentityRefreshesExpiredSessionToken(): void
    {
        $ssoRequests = [];
        $oidcRequests = [];
        [$resolver, $tokenPath] = $this->providerWithArtifacts(
            config: <<<CFG
[profile default]
sso_session = dev
sso_account_id = 123456789012
sso_role_name = SampleRole

[sso-session dev]
sso_region = us-east-1
sso_start_url = https://example.awsapps.com/start
CFG,
            sessionName: 'dev',
            tokenJson: [
                'accessToken' => 'OLD-TOKEN',
                'expiresAt' => gmdate('c', time() - 60),
                'clientId' => 'clientid',
                'clientSecret' => 'clientsecret',
                'registrationExpiresAt' => gmdate('c', time() + 3600),
                'refreshToken' => 'cachedrefresh',
                'startUrl' => 'https://example.awsapps.com/start',
                'region' => 'us-east-1',
            ],
            ssoFactory: static function (string $region) use (&$ssoRequests): object {
                return new FakeSsoPortalClient(
                    'REFRESHEDACCESS',
                    'REFRESHEDSECRET',
                    'REFRESHEDSESSION',
                    requests: $ssoRequests
                );
            },
            oidcFactory: static function (string $region) use (&$oidcRequests): object {
                return new FakeSsoOidcClient($oidcRequests);
            },
        );

        $identity = $resolver->resolveIdentity()->unwrap();

        $this->assertSame('REFRESHEDACCESS', $identity->getAccessKeyId());
        $this->assertCount(1, $oidcRequests);
        $this->assertSame('refresh_token', $oidcRequests[0]->grantType);
        $this->assertSame('clientid', $oidcRequests[0]->clientId);
        $this->assertSame('clientsecret', $oidcRequests[0]->clientSecret);
        $this->assertSame('cachedrefresh', $oidcRequests[0]->refreshToken);
        $this->assertCount(1, $ssoRequests);
        $this->assertSame('NEW-TOKEN', $ssoRequests[0]->accessToken);

        $cached = json_decode((string) file_get_contents($tokenPath), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('NEW-TOKEN', $cached['accessToken']);
        $this->assertSame('NEW-REFRESH', $cached['refreshToken']);
        $this->assertSame('https://example.awsapps.com/start', $cached['startUrl']);
        $this->assertSame('us-east-1', $cached['region']);
    }

    public function testResolveIdentityUsesCachedTokenRegionForCredentialExchange(): void
    {
        $factoryCalls = [];
        $requests = [];
        $provider = $this->providerForConfig(
            config: <<<CFG
[profile default]
sso_session = dev
sso_account_id = 123456789012
sso_role_name = SampleRole

[sso-session dev]
sso_region = us-east-1
sso_start_url = https://example.awsapps.com/start
CFG,
            sessionName: 'dev',
            tokenJson: [
                'accessToken' => 'ACCESS-TOKEN',
                'expiresAt' => gmdate('c', time() + 3600),
                'region' => 'us-west-2',
                'startUrl' => 'https://example.awsapps.com/start',
            ],
            ssoFactory: static function (string $region) use (&$factoryCalls, &$requests): object {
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
        $this->assertSame([['us-west-2']], $factoryCalls);
        $this->assertCount(1, $requests);
        $this->assertSame('ACCESS-TOKEN', $requests[0]->accessToken);
    }

    public function testResolveIdentityUsesCachedTokenRegionForRefresh(): void
    {
        $ssoCalls = [];
        $oidcCalls = [];
        [$resolver, $tokenPath] = $this->providerWithArtifacts(
            config: <<<CFG
[profile default]
sso_session = dev
sso_account_id = 123456789012
sso_role_name = SampleRole

[sso-session dev]
sso_region = us-east-1
sso_start_url = https://config.awsapps.com/start
CFG,
            sessionName: 'dev',
            tokenJson: [
                'accessToken' => 'OLD-TOKEN',
                'expiresAt' => gmdate('c', time() - 60),
                'clientId' => 'clientid',
                'clientSecret' => 'clientsecret',
                'registrationExpiresAt' => gmdate('c', time() + 3600),
                'refreshToken' => 'cachedrefresh',
                'startUrl' => 'https://cached.awsapps.com/start',
                'region' => 'us-west-2',
            ],
            ssoFactory: static function (string $region) use (&$ssoCalls): object {
                $ssoCalls[] = [$region];
                return new FakeSsoPortalClient(
                    'REFRESHEDACCESS',
                    'REFRESHEDSECRET',
                    'REFRESHEDSESSION'
                );
            },
            oidcFactory: static function (string $region) use (&$oidcCalls): object {
                $oidcCalls[] = [$region];
                return new FakeSsoOidcClient();
            },
        );

        $identity = $resolver->resolveIdentity()->unwrap();

        $this->assertSame('REFRESHEDACCESS', $identity->getAccessKeyId());
        $this->assertSame([['us-west-2']], $oidcCalls);
        $this->assertSame([['us-west-2']], $ssoCalls);

        $cached = json_decode((string) file_get_contents($tokenPath), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('us-west-2', $cached['region']);
        $this->assertSame('https://cached.awsapps.com/start', $cached['startUrl']);
    }

    public function testResolveIdentityRejectsMissingSessionDefinition(): void
    {
        $provider = $this->providerForConfig(
            config: <<<CFG
[profile default]
sso_session = missing
sso_account_id = 123456789012
sso_role_name = SampleRole
CFG,
            sessionName: 'missing',
            tokenJson: [
                'accessToken' => 'ACCESS-TOKEN',
                'expiresAt' => gmdate('c', time() + 3600),
            ],
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('does not exist');

        $provider->resolveIdentity()->unwrap();
    }

    public function testResolveIdentityRejectsMismatchedProfileAndSessionSettings(): void
    {
        $provider = $this->providerForConfig(
            config: <<<CFG
[profile default]
sso_session = dev
sso_account_id = 123456789012
sso_role_name = SampleRole
sso_region = us-west-2

[sso-session dev]
sso_region = us-east-1
sso_start_url = https://example.awsapps.com/start
CFG,
            sessionName: 'dev',
            tokenJson: [
                'accessToken' => 'ACCESS-TOKEN',
                'expiresAt' => gmdate('c', time() + 3600),
            ],
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('mismatched sso_region');

        $provider->resolveIdentity()->unwrap();
    }

    public function testDefaultSsoAndOidcClientsNeverBuildTheDefaultCredentialChain(): void
    {
        $provider = new SsoSessionProvider();

        foreach (['getSsoClient' => SsoClient::class, 'getOidcClient' => SsoOidcClient::class] as $name => $class) {
            $client = (new \ReflectionMethod($provider, $name))->invoke($provider, 'us-east-1');

            $this->assertInstanceOf($class, $client);
            $credentials = $client->getConfig()->credentials;
            $this->assertInstanceOf(DefaultCredentialChain::class, $credentials);
            $this->assertNull((new \ReflectionProperty($credentials, 'chain'))->getValue($credentials));
        }
    }

    /**
     * @param null|callable(string):object $ssoFactory
     * @param null|callable(string):object $oidcFactory
     * @param array<string, mixed> $tokenJson
     * @return array{0: IdentityResolverInterface<AwsCredentialsIdentityInterface>, 1: string}
     */
    private function providerWithArtifacts(
        string $config,
        string $sessionName,
        array $tokenJson,
        ?callable $ssoFactory = null,
        ?callable $oidcFactory = null,
    ): array
    {
        $dir = $this->makeTempDir();
        $cacheDir = $dir . '/sso-cache';
        mkdir($cacheDir, 0777, true);
        file_put_contents($dir . '/config', $config);

        $tokenPath = $cacheDir . '/' . sha1($sessionName) . '.json';
        file_put_contents($tokenPath, json_encode($tokenJson, JSON_THROW_ON_ERROR));

        $provider = new SsoSessionProvider($ssoFactory, $oidcFactory, cacheDirectory: $cacheDir);
        $setup = new ChainSetup([
            'aws.configFilePath' => $dir . '/config',
            'aws.sharedCredentialsFilePath' => $dir . '/credentials',
        ]);
        $setup->setCurrentProvider($provider);
        $profileFile = \Aws\Core\Credentials\AwsConfigFile::fromFiles($dir . '/credentials', $dir . '/config');
        $setup->setProperty('aws.profileFile', $profileFile);
        $setup->setProperty('aws.profile', $profileFile->getProfile('default'));
        $provider->setup(AwsCredentialsIdentityInterface::class, $setup);
        $this->assertTrue($setup->isTerminal());
        $this->assertSame('ProfileSsoSession', $setup->registrations()[0]['metadata']->providerName);

        $resolver = $provider->createResolver(AwsCredentialsIdentityInterface::class, $setup);
        $this->assertNotNull($resolver);

        return [$resolver, $tokenPath];
    }

    /**
     * @param null|callable(string):object $ssoFactory
     * @param null|callable(string):object $oidcFactory
     * @param array<string, mixed> $tokenJson
     * @return IdentityResolverInterface<AwsCredentialsIdentityInterface>
     */
    private function providerForConfig(
        string $config,
        string $sessionName,
        array $tokenJson,
        ?callable $ssoFactory = null,
        ?callable $oidcFactory = null,
    ): IdentityResolverInterface
    {
        return $this->providerWithArtifacts($config, $sessionName, $tokenJson, $ssoFactory, $oidcFactory)[0];
    }

    private function makeTempDir(): string
    {
        $dir = sys_get_temp_dir() . '/aws-sso-session-test-' . bin2hex(random_bytes(6));
        mkdir($dir, 0777, true);
        return $dir;
    }
}
