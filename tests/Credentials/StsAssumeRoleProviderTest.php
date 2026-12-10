<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Credentials;

use Aws\Core\Credentials\Provider\ContainerCredentialProvider;
use Aws\Core\Credentials\Provider\SsoSessionProvider;
use Aws\Core\Credentials\Provider\StsAssumeRoleProvider;
use Aws\Services\Sts\Input\AssumeRoleRequest;
use Aws\Tests\Credentials\Utils\FakeAssumeRoleStsClient;
use Aws\Tests\Credentials\Utils\FakeSourceAwareAssumeRoleStsClient;
use Aws\Tests\Credentials\Utils\FakeSsoOidcClient;
use Aws\Tests\Credentials\Utils\FakeSsoPortalClient;
use Aws\Tests\Utils\Http\MockHttpClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityResolverInterface;
use Smithy\Auth\NonRecoverableIdentityException;
use Smithy\Http\Message\Response;

final class StsAssumeRoleProviderTest extends TestCase
{
    private const VARS = [
        'AWS_ACCESS_KEY_ID',
        'AWS_SECRET_ACCESS_KEY',
        'AWS_SESSION_TOKEN',
        'AWS_REGION',
        'AWS_DEFAULT_REGION',
        'AWS_STS_REGIONAL_ENDPOINTS',
        'AWS_PROFILE',
        'AWS_CONTAINER_CREDENTIALS_FULL_URI',
        'AWS_CONTAINER_CREDENTIALS_RELATIVE_URI',
        'AWS_CONTAINER_AUTHORIZATION_TOKEN',
        'AWS_CONTAINER_AUTHORIZATION_TOKEN_FILE',
    ];

    /** @var array<string, string|false> */
    private array $originalEnv = [];

    protected function setUp(): void
    {
        StsAssumeRoleProvider::resetGeneratedSessionNameForTests();

        foreach (self::VARS as $name) {
            $this->originalEnv[$name] = getenv($name);
            putenv($name);
            unset($_ENV[$name]);
        }
    }

    protected function tearDown(): void
    {
        foreach (self::VARS as $name) {
            $prior = $this->originalEnv[$name] ?? false;
            if ($prior === false) {
                putenv($name);
                unset($_ENV[$name]);
            } else {
                putenv("{$name}={$prior}");
                $_ENV[$name] = $prior;
            }
        }
    }

    public function testSetupRegistersTerminalResolverWhenAssumeRoleProfileIsConfigured(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents($dir . '/config', <<<CFG
[profile default]
role_arn = arn:aws:iam::123456789012:role/demo
source_profile = base

[profile base]
aws_access_key_id = AKID
aws_secret_access_key = SECRET
CFG);

        $provider = new StsAssumeRoleProvider();
        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup([
            'aws.configFilePath' => $dir . '/config',
            'aws.sharedCredentialsFilePath' => $dir . '/credentials',
        ]);
        $setup->setCurrentProvider($provider);

        // Shared-config provider would normally populate this first.
        $setup->setProperty('aws.profileFile', \Aws\Core\Credentials\AwsConfigFile::fromFiles($dir . '/credentials', $dir . '/config'));
        $setup->setProperty('aws.profile', $setup->getProperty('aws.profileFile')->getProfile('default'));

        $provider->setup($setup);

        $this->assertCount(1, $setup->registrations());
        $this->assertTrue($setup->registrations()[0]['terminal']);
        $this->assertSame(
            ['o', 'i'],
            $setup->registrations()[0]['metadata']->featureIds
        );
    }

    public function testSetupUsesCredentialSourceFeatureIdsWhenConfigured(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents($dir . '/config', <<<CFG
[profile default]
role_arn = arn:aws:iam::123456789012:role/demo
credential_source = Environment
CFG);

        $provider = new StsAssumeRoleProvider();
        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup([
            'aws.configFilePath' => $dir . '/config',
            'aws.sharedCredentialsFilePath' => $dir . '/credentials',
        ]);
        $setup->setCurrentProvider($provider);
        $setup->setProperty('aws.profileFile', \Aws\Core\Credentials\AwsConfigFile::fromFiles($dir . '/credentials', $dir . '/config'));
        $setup->setProperty('aws.profile', $setup->getProperty('aws.profileFile')->getProfile('default'));

        $provider->setup($setup);

        $this->assertCount(1, $setup->registrations());
        $this->assertSame(
            ['p', 'i'],
            $setup->registrations()[0]['metadata']->featureIds
        );
    }

    public function testResolveIdentityUsesSourceProfileStaticCredentials(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents($dir . '/config', <<<CFG
[profile default]
role_arn = arn:aws:iam::123456789012:role/demo
source_profile = base
role_session_name = demo-session
external_id = ext-123
duration_seconds = 1800
region = eu-west-1
sts_regional_endpoints = legacy

[profile base]
aws_access_key_id = AKID
aws_secret_access_key = SECRET
aws_session_token = TOKEN
CFG);

        $factoryCalls = [];
        $requests = [];
        $provider = new StsAssumeRoleProvider(
            clientFactory: static function ($sourceCredentials, string $region) use (&$factoryCalls, &$requests): object {
                $factoryCalls[] = [$sourceCredentials->getAccessKeyId(), ...array_slice(func_get_args(), 1)];
                return new FakeAssumeRoleStsClient(
                    $requests,
                    accessKeyId: 'ROLEKEY',
                    secretAccessKey: 'ROLESECRET',
                    sessionToken: 'ROLETOKEN'
                );
            },
        );

        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup([
            'aws.configFilePath' => $dir . '/config',
            'aws.sharedCredentialsFilePath' => $dir . '/credentials',
        ]);
        $setup->setCurrentProvider($provider);
        $setup->setProperty('aws.profileFile', \Aws\Core\Credentials\AwsConfigFile::fromFiles($dir . '/credentials', $dir . '/config'));
        $setup->setProperty('aws.profile', $setup->getProperty('aws.profileFile')->getProfile('default'));

        $provider->setup($setup);
        $resolver = $setup->registrations()[0]['resolver'];
        $identity = $resolver->resolveIdentity()->unwrap();

        $this->assertSame('ROLEKEY', $identity->getAccessKeyId());
        $this->assertSame([['AKID', 'eu-west-1']], $factoryCalls);
        $this->assertCount(1, $requests);
        $this->assertSame('arn:aws:iam::123456789012:role/demo', $requests[0]->roleArn);
        $this->assertSame('demo-session', $requests[0]->roleSessionName);
        $this->assertSame('ext-123', $requests[0]->externalId);
        $this->assertSame(1800, $requests[0]->durationSeconds);
    }

    public function testResolveIdentityGeneratesAnSdkPrefixedSessionNameWhenNoneIsConfigured(): void
    {
        $requests = [];
        $resolver = $this->providerForConfig(<<<CFG
[default]
role_arn = arn:aws:iam::123456789012:role/demo
region = us-east-1
source_profile = base

[profile base]
aws_access_key_id = AKID
aws_secret_access_key = SECRET
CFG, static function () use (&$requests): object {
            return new FakeAssumeRoleStsClient($requests, accessKeyId: 'K', secretAccessKey: 'S', sessionToken: 'T');
        });

        $resolver->resolveIdentity()->unwrap();

        $this->assertMatchesRegularExpression('/^aws-sdk-php-[0-9a-f]{32}$/', (string) $requests[0]->roleSessionName);
    }

    public function testResolveIdentitySupportsNestedAssumeRoleChains(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents($dir . '/config', <<<CFG
[profile default]
role_arn = arn:aws:iam::123456789012:role/RoleA
region = us-east-1
source_profile = B

[profile B]
role_arn = arn:aws:iam::123456789012:role/RoleB
region = us-east-1
source_profile = C

[profile C]
aws_access_key_id = BASEKEY
aws_secret_access_key = BASESECRET
CFG);

        $factoryCalls = [];
        $requests = [];
        $provider = new StsAssumeRoleProvider(
            clientFactory: static function ($sourceCredentials, string $region) use (&$factoryCalls, &$requests): object {
                $factoryCalls[] = [$sourceCredentials->getAccessKeyId(), ...array_slice(func_get_args(), 1)];
                return new FakeAssumeRoleStsClient(
                    $requests,
                    accessKeyIdFor: static fn(AssumeRoleRequest $request): string => str_contains(
                        (string) $request->roleArn,
                        'RoleB'
                    ) ? 'ROLEBKEY' : 'ROLEAKEY'
                );
            },
        );

        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup([
            'aws.configFilePath' => $dir . '/config',
            'aws.sharedCredentialsFilePath' => $dir . '/credentials',
        ]);
        $setup->setCurrentProvider($provider);
        $setup->setProperty('aws.profileFile', \Aws\Core\Credentials\AwsConfigFile::fromFiles($dir . '/credentials', $dir . '/config'));
        $setup->setProperty('aws.profile', $setup->getProperty('aws.profileFile')->getProfile('default'));

        $provider->setup($setup);
        $identity = $setup->registrations()[0]['resolver']
            ->resolveIdentity()
            ->unwrap();

        $this->assertSame('ROLEAKEY', $identity->getAccessKeyId());
        $this->assertSame([
            ['BASEKEY', 'us-east-1'],
            ['ROLEBKEY', 'us-east-1'],
        ], $factoryCalls);
        $this->assertCount(2, $requests);
        $this->assertSame('arn:aws:iam::123456789012:role/RoleB', $requests[0]->roleArn);
        $this->assertSame('arn:aws:iam::123456789012:role/RoleA', $requests[1]->roleArn);
    }

    public function testResolveIdentityRejectsBothSourceProfileAndCredentialSource(): void
    {
        $provider = $this->providerForConfig(<<<CFG
[profile default]
role_arn = arn:aws:iam::123456789012:role/demo
source_profile = base
credential_source = Environment

[profile base]
aws_access_key_id = AKID
aws_secret_access_key = SECRET
CFG);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('both source_profile and credential_source');

        $provider->resolveIdentity()->unwrap();
    }

    public function testResolveIdentitySupportsEnvironmentCredentialSource(): void
    {
        putenv('AWS_ACCESS_KEY_ID=ENVKEY');
        $_ENV['AWS_ACCESS_KEY_ID'] = 'ENVKEY';
        putenv('AWS_SECRET_ACCESS_KEY=ENVSECRET');
        $_ENV['AWS_SECRET_ACCESS_KEY'] = 'ENVSECRET';
        putenv('AWS_SESSION_TOKEN=ENVTOKEN');
        $_ENV['AWS_SESSION_TOKEN'] = 'ENVTOKEN';

        $requests = [];
        $provider = $this->providerForConfig(<<<CFG
[profile default]
role_arn = arn:aws:iam::123456789012:role/demo
region = us-east-1
credential_source = Environment
CFG, static function ($sourceCredentials, string $region) use (&$requests): object {
            return new FakeSourceAwareAssumeRoleStsClient($requests, $sourceCredentials);
        });

        $identity = $provider->resolveIdentity()->unwrap();

        $this->assertSame('ASSUMED', $identity->getAccessKeyId());
        $this->assertCount(1, $requests);
        $this->assertSame('ENVKEY', $requests[0]['sourceKey']);
        $this->assertSame('ENVTOKEN', $requests[0]['sessionToken']);
        $this->assertSame('arn:aws:iam::123456789012:role/demo', $requests[0]['request']->roleArn);
    }

    public function testResolveIdentityRejectsPartialEnvironmentCredentialSource(): void
    {
        putenv('AWS_ACCESS_KEY_ID=ENVKEY');
        $_ENV['AWS_ACCESS_KEY_ID'] = 'ENVKEY';

        $provider = $this->providerForConfig(<<<CFG
[profile default]
role_arn = arn:aws:iam::123456789012:role/demo
credential_source = Environment
CFG);

        $this->expectException(
            \RuntimeException::class
        );
        $this->expectExceptionMessage(
            'credential_source=Environment produced partial credentials'
        );

        $provider->resolveIdentity()->unwrap();
    }

    public function testResolveIdentitySupportsEcsContainerCredentialSource(): void
    {
        putenv('AWS_CONTAINER_CREDENTIALS_FULL_URI=http://127.0.0.1/credentials');

        $httpClient = new MockHttpClient();
        $httpClient->queueResponse(new Response(
            200,
            ['Content-Type' => 'application/json'],
            '{"AccessKeyId":"CONTAINERKEY","SecretAccessKey":"CONTAINERSECRET","Token":"CONTAINERTOKEN"}',
        ));

        $requests = [];
        $provider = $this->providerForConfig(<<<CFG
[profile default]
role_arn = arn:aws:iam::123456789012:role/demo
region = us-east-1
credential_source = EcsContainer
CFG, static function ($sourceCredentials, string $region) use (&$requests): object {
            return new FakeSourceAwareAssumeRoleStsClient($requests, $sourceCredentials);
        }, new ContainerCredentialProvider($httpClient));

        $identity = $provider->resolveIdentity()->unwrap();

        $this->assertSame('ASSUMED', $identity->getAccessKeyId());
        $this->assertCount(1, $requests);
        $this->assertSame('CONTAINERKEY', $requests[0]['sourceKey']);
        $this->assertSame('arn:aws:iam::123456789012:role/demo', $requests[0]['request']->roleArn);
    }

    public function testResolveIdentityAllowsDirectSelfReferenceWithStaticCredentials(): void
    {
        $requests = [];
        $provider = $this->providerForConfig(<<<CFG
[profile default]
aws_access_key_id = SELFKEY
aws_secret_access_key = SELFSECRET
role_arn = arn:aws:iam::123456789012:role/demo
region = us-east-1
source_profile = default
CFG, static function ($sourceCredentials, string $region) use (&$requests): object {
            return new FakeAssumeRoleStsClient($requests);
        });

        $identity = $provider->resolveIdentity()->unwrap();

        $this->assertSame('ASSUMED', $identity->getAccessKeyId());
        $this->assertCount(1, $requests);
    }

    public function testResolveIdentityRejectsCircularChainsEvenWhenVisitedProfileHasStaticCredentials(): void
    {
        $provider = $this->providerForConfig(<<<CFG
[profile default]
aws_access_key_id = ROOTKEY
aws_secret_access_key = ROOTSECRET
role_arn = arn:aws:iam::123456789012:role/RoleA
source_profile = B

[profile B]
role_arn = arn:aws:iam::123456789012:role/RoleB
source_profile = default
CFG);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('circular assume-role chain');

        $provider->resolveIdentity()->unwrap();
    }

    public function testResolveIdentityRejectsSsoSourceProfileWithoutSession(): void
    {
        $resolver = $this->providerForConfig(<<<CFG
[profile default]
role_arn = arn:aws:iam::123456789012:role/RoleA
source_profile = inline

[profile inline]
sso_account_id = 123456789012
sso_role_name = SampleRole
sso_region = us-east-1
sso_start_url = https://example.awsapps.com/start
CFG);

        $this->expectException(NonRecoverableIdentityException::class);
        $this->expectExceptionMessage('Source profile inline uses SSO settings without an sso_session');

        $resolver->resolveIdentity()->unwrap();
    }

    public function testResolveIdentitySupportsSsoSessionSourceProfile(): void
    {
        $dir = $this->makeTempDir();
        $cacheDir = $dir . '/sso-cache';
        mkdir($cacheDir, 0777, true);
        $config = <<<CFG
[profile default]
role_arn = arn:aws:iam::123456789012:role/RoleA
region = us-east-1
source_profile = session

[profile session]
sso_session = dev
sso_account_id = 123456789012
sso_role_name = SampleRole

[sso-session dev]
sso_region = us-east-1
sso_start_url = https://example.awsapps.com/start
CFG;
        file_put_contents($cacheDir . '/' . sha1('dev') . '.json', json_encode([
            'accessToken' => 'SESSION-TOKEN',
            'expiresAt' => gmdate('c', time() + 3600),
        ], JSON_THROW_ON_ERROR));

        $ssoRequests = [];
        $ssoSessionProvider = new SsoSessionProvider(
            static function (string $region) use (&$ssoRequests): object {
                return new FakeSsoPortalClient(
                    'SESSIONKEY',
                    'SESSIONSECRET',
                    'SESSIONTOKEN',
                    requests: $ssoRequests
                );
            },
            static function (string $region): object {
                return new FakeSsoOidcClient(
                    failureMessage: 'OIDC refresh should not be called for a fresh cached token'
                );
            },
            cacheDirectory: $cacheDir,
        );

        $factoryCalls = [];
        $requests = [];
        $resolver = $this->providerForConfig(
            $config,
            static function ($sourceCredentials, string $region) use (&$factoryCalls, &$requests): object {
                $factoryCalls[] = [$sourceCredentials->getAccessKeyId(), ...array_slice(func_get_args(), 1)];
                return new FakeAssumeRoleStsClient(
                    $requests,
                    secretAccessKey: 'ASSUMEDSECRET',
                    sessionToken: 'ASSUMEDTOKEN'
                );
            },
            ssoSessionProvider: $ssoSessionProvider,
        );

        $identity = $resolver->resolveIdentity()->unwrap();

        $this->assertSame('ASSUMED', $identity->getAccessKeyId());
        $this->assertSame([['SESSIONKEY', 'us-east-1']], $factoryCalls);
        $this->assertCount(1, $requests);
        $this->assertCount(1, $ssoRequests);
        $this->assertSame('SampleRole', $ssoRequests[0]->roleName);
        $this->assertSame('123456789012', $ssoRequests[0]->accountId);
        $this->assertSame('SESSION-TOKEN', $ssoRequests[0]->accessToken);
        $this->assertSame('arn:aws:iam::123456789012:role/RoleA', $requests[0]->roleArn);
    }

    #[DataProvider('noRegionProvider')]
    public function testResolveIdentityFailsWhenNoRegionIsResolved(string $profileLines): void
    {
        $factoryCalls = [];
        $requests = [];
        $resolver = $this->providerForConfig(
            "[profile default]\nrole_arn = arn:aws:iam::123456789012:role/demo\nsource_profile = base\n"
                . $profileLines
                . "\n[profile base]\naws_access_key_id = AKID\naws_secret_access_key = SECRET\n",
            static function ($sourceCredentials, string $region) use (&$factoryCalls, &$requests): object {
                $factoryCalls[] = $region;
                return new FakeAssumeRoleStsClient($requests);
            },
        );

        try {
            $resolver->resolveIdentity()->unwrap();
            $this->fail('Expected a missing region failure');
        } catch (NonRecoverableIdentityException $e) {
            $this->assertStringContainsString('StsAssumeRoleProvider', $e->getMessage());
            $this->assertStringContainsString('region option, AWS_REGION', $e->getMessage());
            $this->assertStringContainsString('`region` in the profile', $e->getMessage());
        }

        $this->assertSame([], $factoryCalls);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function noRegionProvider(): iterable
    {
        yield 'no region anywhere' => [''];
        yield 'legacy profile key without a region' => ["sts_regional_endpoints = legacy\n"];
    }

    public function testResolveIdentityUsesRegionFromProperties(): void
    {
        $factoryCalls = [];
        $requests = [];
        $resolver = $this->providerForConfig(
            "[profile default]\nrole_arn = arn:aws:iam::123456789012:role/demo\nsource_profile = base\n"
                . "\n[profile base]\naws_access_key_id = AKID\naws_secret_access_key = SECRET\n",
            static function ($sourceCredentials, string $region) use (&$factoryCalls, &$requests): object {
                $factoryCalls[] = $region;
                return new FakeAssumeRoleStsClient($requests);
            },
        );

        $resolver->resolveIdentity(['region' => 'sa-east-1'])->unwrap();

        $this->assertSame(['sa-east-1'], $factoryCalls);
    }

    /**
     * @param array<string, string> $env
     */
    #[DataProvider('endpointModeProvider')]
    public function testResolveIdentityChoosesStsEndpoint(
        string $profileLines,
        array $env,
        string $expectedRegion,
    ): void
    {
        foreach ($env as $name => $value) {
            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
        }

        $factoryCalls = [];
        $requests = [];
        $resolver = $this->providerForConfig(
            "[profile default]\nrole_arn = arn:aws:iam::123456789012:role/demo\nsource_profile = base\n"
                . $profileLines
                . "\n[profile base]\naws_access_key_id = AKID\naws_secret_access_key = SECRET\n",
            static function ($sourceCredentials, string $region) use (&$factoryCalls, &$requests): object {
                $factoryCalls[] = array_slice(func_get_args(), 1);
                return new FakeAssumeRoleStsClient($requests);
            },
        );

        $resolver->resolveIdentity()->unwrap();

        $this->assertSame([[$expectedRegion]], $factoryCalls);
    }

    /**
     * @return iterable<string, array{string, array<string, string>, string}>
     */
    public static function endpointModeProvider(): iterable
    {
        yield 'region from AWS_REGION is regional' => ['', ['AWS_REGION' => 'eu-west-2'], 'eu-west-2'];
        yield 'region from profile is regional' => ["region = ap-south-1\n", [], 'ap-south-1'];
        yield 'region from AWS_DEFAULT_REGION is regional' => ['', ['AWS_DEFAULT_REGION' => 'eu-north-1'], 'eu-north-1'];
        yield 'legacy env is ignored with a region' => [
            "region = ap-south-1\n",
            ['AWS_STS_REGIONAL_ENDPOINTS' => 'LEGACY'],
            'ap-south-1',
        ];
        yield 'legacy profile key is ignored with a region' => [
            "region = ap-south-1\nsts_regional_endpoints = legacy\n",
            [],
            'ap-south-1',
        ];
    }

    /**
     * @return IdentityResolverInterface<AwsCredentialsIdentityInterface>
     */
    private function providerForConfig(
        string $config,
        ?callable $factory = null,
        ?ContainerCredentialProvider $containerCredentialProvider = null,
        ?SsoSessionProvider $ssoSessionProvider = null,
    ): IdentityResolverInterface
    {
        $dir = $this->makeTempDir();
        file_put_contents($dir . '/config', $config);

        $provider = new StsAssumeRoleProvider(
            $factory,
            containerCredentialProvider: $containerCredentialProvider,
            ssoSessionProvider: $ssoSessionProvider,
        );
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

        return $setup->registrations()[0]['resolver'];
    }

    private function makeTempDir(): string
    {
        $dir = sys_get_temp_dir() . '/aws-assume-role-test-' . bin2hex(random_bytes(6));
        mkdir($dir, 0777, true);
        return $dir;
    }
}
