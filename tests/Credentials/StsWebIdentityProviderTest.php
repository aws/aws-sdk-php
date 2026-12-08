<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Credentials;

use Aws\Core\Credentials\DefaultCredentialChain;
use Aws\Core\Credentials\Provider\StsWebIdentityProvider;
use Aws\Services\Sts\Input\AssumeRoleWithWebIdentityRequest;
use Aws\Services\Sts\Output\AssumeRoleWithWebIdentityResponse;
use Aws\Services\Sts\Shape\AssumedRoleUser;
use Aws\Services\Sts\Shape\Credentials;
use Aws\Services\Sts\StsClient;
use Aws\Tests\Credentials\Utils\FakeWebIdentityStsClient;
use Aws\Tests\Credentials\Utils\TestExpiredTokenException;
use Aws\Tests\Credentials\Utils\TestIdpCommunicationErrorException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\ChainSetup;

final class StsWebIdentityProviderTest extends TestCase
{
    private const VARS = [
        'AWS_WEB_IDENTITY_TOKEN_FILE',
        'AWS_ROLE_ARN',
        'AWS_ROLE_SESSION_NAME',
        'AWS_REGION',
        'AWS_DEFAULT_REGION',
        'AWS_STS_REGIONAL_ENDPOINTS',
        'AWS_PROFILE',
    ];

    /** @var array<string, string|false> */
    private array $originalEnv = [];

    protected function setUp(): void
    {
        StsWebIdentityProvider::resetGeneratedSessionNameForTests();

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

    public function testSetupRegistersResolverWhenEnvironmentWebIdentityIsConfigured(): void
    {
        $tokenFile = $this->makeTokenFile("TOKEN\n");
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $tokenFile);
        $_ENV['AWS_WEB_IDENTITY_TOKEN_FILE'] = $tokenFile;
        putenv('AWS_ROLE_ARN=arn:aws:iam::123456789012:role/demo');
        $_ENV['AWS_ROLE_ARN'] = 'arn:aws:iam::123456789012:role/demo';

        $provider = new StsWebIdentityProvider();
        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup();
        $setup->setCurrentProvider($provider);
        $provider->setup($setup);

        $this->assertCount(1, $setup->registrations());
        $this->assertTrue($setup->registrations()[0]['terminal']);
    }

    public function testResolveIdentityUsesEnvironmentSourceAndPassesResolvedEndpoint(): void
    {
        $tokenFile = $this->makeTokenFile("TOKEN\n");
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $tokenFile);
        $_ENV['AWS_WEB_IDENTITY_TOKEN_FILE'] = $tokenFile;
        putenv('AWS_ROLE_ARN=arn:aws:iam::123456789012:role/demo');
        $_ENV['AWS_ROLE_ARN'] = 'arn:aws:iam::123456789012:role/demo';
        putenv('AWS_ROLE_SESSION_NAME=demo-session');
        $_ENV['AWS_ROLE_SESSION_NAME'] = 'demo-session';

        $factoryCalls = [];
        $requests = [];
        $provider = new StsWebIdentityProvider(
            clientFactory: static function (string $region, bool $useGlobalEndpoint) use (&$factoryCalls, &$requests): object {
                $factoryCalls[] = [$region, $useGlobalEndpoint];
                return new FakeWebIdentityStsClient(
                    $requests,
                    static fn (): AssumeRoleWithWebIdentityResponse
                        => new AssumeRoleWithWebIdentityResponse(
                            credentials: new Credentials(
                                accessKeyId: 'WEBKEY',
                                secretAccessKey: 'WEBSECRET',
                                sessionToken: 'WEBTOKEN',
                                expiration: (float) (time() + 3600),
                            ),
                            assumedRoleUser: new AssumedRoleUser(
                                assumedRoleId: 'ARO123EXAMPLE:demo-session',
                                arn: 'arn:aws:sts::123456789012:assumed-role/demo/demo-session',
                            ),
                        )
                );
            },
        );

        $identity = $provider->resolveIdentity(['region' => 'us-west-2'])->unwrap();

        $this->assertSame('WEBKEY', $identity->getAccessKeyId());
        $this->assertSame('WEBSECRET', $identity->getSecretAccessKey());
        $this->assertSame('WEBTOKEN', $identity->getSessionToken());
        $this->assertSame([['us-west-2', false]], $factoryCalls);
        $this->assertCount(1, $requests);
        $this->assertSame('arn:aws:iam::123456789012:role/demo', $requests[0]->roleArn);
        $this->assertSame('demo-session', $requests[0]->roleSessionName);
        $this->assertSame('TOKEN', $requests[0]->webIdentityToken);
    }

    public function testResolveIdentityGeneratesAnSdkPrefixedSessionNameWhenNoneIsConfigured(): void
    {
        $tokenFile = $this->makeTokenFile("TOKEN\n");
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $tokenFile);
        $_ENV['AWS_WEB_IDENTITY_TOKEN_FILE'] = $tokenFile;
        putenv('AWS_ROLE_ARN=arn:aws:iam::123456789012:role/demo');
        $_ENV['AWS_ROLE_ARN'] = 'arn:aws:iam::123456789012:role/demo';

        $requests = [];
        $provider = new StsWebIdentityProvider(
            clientFactory: static function () use (&$requests): object {
                return new FakeWebIdentityStsClient(
                    $requests,
                    static fn (): AssumeRoleWithWebIdentityResponse
                        => new AssumeRoleWithWebIdentityResponse(
                            credentials: new Credentials(
                                accessKeyId: 'K',
                                secretAccessKey: 'S',
                                sessionToken: 'T',
                                expiration: (float) (time() + 3600),
                            ),
                        )
                );
            },
        );

        $provider->resolveIdentity(['region' => 'us-west-2'])->unwrap();

        $this->assertMatchesRegularExpression('/^aws-sdk-php-[0-9a-f]{32}$/', (string) $requests[0]->roleSessionName);
    }

    public function testResolveIdentityRereadsTokenOnRefreshAndCachesFreshCredentials(): void
    {
        $tokenFile = $this->makeTokenFile('TOKEN-ONE');
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $tokenFile);
        $_ENV['AWS_WEB_IDENTITY_TOKEN_FILE'] = $tokenFile;
        putenv('AWS_ROLE_ARN=arn:aws:iam::123456789012:role/demo');
        $_ENV['AWS_ROLE_ARN'] = 'arn:aws:iam::123456789012:role/demo';
        putenv('AWS_ROLE_SESSION_NAME=refresh-session');
        $_ENV['AWS_ROLE_SESSION_NAME'] = 'refresh-session';

        $requests = [];
        $responses = [
            new AssumeRoleWithWebIdentityResponse(
                credentials: new Credentials(
                    accessKeyId: 'FIRST',
                    secretAccessKey: 'SECRET-1',
                    sessionToken: 'TOKEN-1',
                    expiration: (float) (time() + 120),
                ),
            ),
            new AssumeRoleWithWebIdentityResponse(
                credentials: new Credentials(
                    accessKeyId: 'SECOND',
                    secretAccessKey: 'SECRET-2',
                    sessionToken: 'TOKEN-2',
                    expiration: (float) (time() + 3600),
                ),
            ),
        ];

        $provider = new StsWebIdentityProvider(
            clientFactory: static function (string $region, bool $useGlobalEndpoint) use (&$requests, &$responses): object {
                return new FakeWebIdentityStsClient(
                    $requests,
                    static function () use (&$responses): AssumeRoleWithWebIdentityResponse {
                        return array_shift($responses)
                            ?? throw new \LogicException('No STS response queued.');
                    }
                );
            },
        );

        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup();
        $setup->setCurrentProvider($provider);
        $provider->setup($setup);
        $provider = $setup->registrations()[0]['resolver'];

        $first = $provider->resolveIdentity(['region' => 'us-east-1'])->unwrap();
        file_put_contents($tokenFile, 'TOKEN-TWO');
        $second = $provider->resolveIdentity(['region' => 'us-east-1'])->unwrap();
        file_put_contents($tokenFile, 'TOKEN-THREE');
        $third = $provider->resolveIdentity(['region' => 'us-east-1'])->unwrap();

        $this->assertSame('FIRST', $first->getAccessKeyId());
        $this->assertSame('SECOND', $second->getAccessKeyId());
        $this->assertSame('SECOND', $third->getAccessKeyId());
        $this->assertCount(2, $requests);
        $this->assertSame('TOKEN-TWO', $requests[1]->webIdentityToken);
    }

    public function testResolveIdentityRetriesExpiredTokenWithReloadedToken(): void
    {
        $tokenFile = $this->makeTokenFile('TOKEN-ONE');
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $tokenFile);
        $_ENV['AWS_WEB_IDENTITY_TOKEN_FILE'] = $tokenFile;
        putenv('AWS_ROLE_ARN=arn:aws:iam::123456789012:role/demo');
        $_ENV['AWS_ROLE_ARN'] = 'arn:aws:iam::123456789012:role/demo';

        $requests = [];
        $provider = new StsWebIdentityProvider(
            clientFactory: static function (string $region, bool $useGlobalEndpoint) use (&$requests, $tokenFile): object {
                return new FakeWebIdentityStsClient(
                    $requests,
                    static function (
                        AssumeRoleWithWebIdentityRequest $request,
                        int $call
                    ) use ($tokenFile): AssumeRoleWithWebIdentityResponse {
                        if ($call === 1) {
                            file_put_contents($tokenFile, 'TOKEN-TWO');
                            throw new TestExpiredTokenException('expired');
                        }

                        return new AssumeRoleWithWebIdentityResponse(
                            credentials: new Credentials(
                                accessKeyId: 'RETRIED',
                                secretAccessKey: 'SECRET',
                                sessionToken: 'TOKEN',
                                expiration: (float) (time() + 3600),
                            ),
                        );
                    }
                );
            },
        );

        $identity = $provider->resolveIdentity(['region' => 'us-east-1'])->unwrap();

        $this->assertSame('RETRIED', $identity->getAccessKeyId());
        $this->assertCount(2, $requests);
        $this->assertSame('TOKEN-ONE', $requests[0]->webIdentityToken);
        $this->assertSame('TOKEN-TWO', $requests[1]->webIdentityToken);
    }

    public function testResolveIdentityRetriesIdpCommunicationErrorWithoutReloadingToken(): void
    {
        $tokenFile = $this->makeTokenFile('TOKEN-ONE');
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $tokenFile);
        $_ENV['AWS_WEB_IDENTITY_TOKEN_FILE'] = $tokenFile;
        putenv('AWS_ROLE_ARN=arn:aws:iam::123456789012:role/demo');
        $_ENV['AWS_ROLE_ARN'] = 'arn:aws:iam::123456789012:role/demo';

        $requests = [];
        $provider = new StsWebIdentityProvider(
            clientFactory: static function (string $region, bool $useGlobalEndpoint) use (&$requests, $tokenFile): object {
                return new FakeWebIdentityStsClient(
                    $requests,
                    static function (
                        AssumeRoleWithWebIdentityRequest $request,
                        int $call
                    ) use ($tokenFile): AssumeRoleWithWebIdentityResponse {
                        if ($call === 1) {
                            file_put_contents($tokenFile, 'TOKEN-TWO');
                            throw new TestIdpCommunicationErrorException('temporary');
                        }

                        return new AssumeRoleWithWebIdentityResponse(
                            credentials: new Credentials(
                                accessKeyId: 'RETRIED',
                                secretAccessKey: 'SECRET',
                                sessionToken: 'TOKEN',
                                expiration: (float) (time() + 3600),
                            ),
                        );
                    }
                );
            },
        );

        $identity = $provider->resolveIdentity(['region' => 'us-east-1'])->unwrap();

        $this->assertSame('RETRIED', $identity->getAccessKeyId());
        $this->assertCount(2, $requests);
        $this->assertSame('TOKEN-ONE', $requests[0]->webIdentityToken);
        $this->assertSame('TOKEN-ONE', $requests[1]->webIdentityToken);
    }

    public function testGeneratedSessionNameIsProcessStableAcrossCalls(): void
    {
        $tokenFile = $this->makeTokenFile('TOKEN-ONE');
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $tokenFile);
        $_ENV['AWS_WEB_IDENTITY_TOKEN_FILE'] = $tokenFile;
        putenv('AWS_ROLE_ARN=arn:aws:iam::123456789012:role/demo');
        $_ENV['AWS_ROLE_ARN'] = 'arn:aws:iam::123456789012:role/demo';

        $requests = [];
        $provider = new StsWebIdentityProvider(
            clientFactory: static function (string $region, bool $useGlobalEndpoint) use (&$requests): object {
                return new FakeWebIdentityStsClient(
                    $requests,
                    static fn (): AssumeRoleWithWebIdentityResponse
                        => new AssumeRoleWithWebIdentityResponse(
                            credentials: new Credentials(
                                accessKeyId: 'KEY',
                                secretAccessKey: 'SECRET',
                                sessionToken: 'TOKEN',
                                expiration: (float) (time() + 30),
                            ),
                        )
                );
            },
        );

        $identity = $provider
            ->resolveIdentity(['region' => 'us-east-1'])
            ->unwrap();
        $provider->invalidate($identity);
        $provider->resolveIdentity(['region' => 'us-east-1'])->unwrap();

        $this->assertCount(2, $requests);
        $this->assertSame($requests[0]->roleSessionName, $requests[1]->roleSessionName);
        $this->assertMatchesRegularExpression('/^[\w+=,.@-]+$/', (string) $requests[0]->roleSessionName);
    }

    public function testProviderCanLoadProfileWithoutSharedConfigSetup(): void
    {
        $dir = $this->makeTempDir();
        $tokenFile = $dir . '/profile-token';
        file_put_contents($tokenFile, 'PROFILE-TOKEN');
        file_put_contents($dir . '/config', <<<CFG
[profile default]
role_arn = arn:aws:iam::123456789012:role/profile-demo
web_identity_token_file = {$tokenFile}
role_session_name = profile-session
region = eu-west-1
sts_regional_endpoints = legacy
CFG);

        $factoryCalls = [];
        $requests = [];
        $provider = new StsWebIdentityProvider(
            clientFactory: static function (string $region, bool $useGlobalEndpoint) use (&$factoryCalls, &$requests): object {
                $factoryCalls[] = [$region, $useGlobalEndpoint];
                return new FakeWebIdentityStsClient(
                    $requests,
                    static fn (): AssumeRoleWithWebIdentityResponse
                        => new AssumeRoleWithWebIdentityResponse(
                            credentials: new Credentials(
                                accessKeyId: 'PROFILEKEY',
                                secretAccessKey: 'PROFILESECRET',
                                sessionToken: 'PROFILETOKEN',
                                expiration: (float) (time() + 3600),
                            ),
                        )
                );
            },
        );

        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup([
            'aws.configFilePath' => $dir . '/config',
            'aws.sharedCredentialsFilePath' => $dir . '/credentials',
        ]);
        $setup->setCurrentProvider($provider);
        $provider->setup($setup);

        $resolver = $setup->registrations()[0]['resolver'];
        $identity = $resolver->resolveIdentity()->unwrap();

        $this->assertSame('PROFILEKEY', $identity->getAccessKeyId());
        $this->assertSame([['eu-west-1', true]], $factoryCalls);
        $this->assertSame('profile-session', $requests[0]->roleSessionName);
    }

    /**
     * @param array<string, string> $env
     */
    #[DataProvider('endpointModeProvider')]
    public function testResolveIdentityChoosesStsEndpoint(
        string $profileLines,
        array $env,
        string $expectedRegion,
        bool $expectedGlobal,
    ): void
    {
        $dir = $this->makeTempDir();
        $tokenFile = $dir . '/token';
        file_put_contents($tokenFile, 'TOKEN');
        file_put_contents($dir . '/config', "[profile default]\nrole_arn = arn:aws:iam::123456789012:role/demo\n"
            . "web_identity_token_file = {$tokenFile}\n" . $profileLines);
        foreach ($env as $name => $value) {
            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
        }

        $factoryCalls = [];
        $requests = [];
        $provider = new StsWebIdentityProvider(
            clientFactory: static function (string $region, bool $useGlobalEndpoint) use (&$factoryCalls, &$requests): object {
                $factoryCalls[] = [$region, $useGlobalEndpoint];
                return new FakeWebIdentityStsClient(
                    $requests,
                    static fn (): AssumeRoleWithWebIdentityResponse
                        => new AssumeRoleWithWebIdentityResponse(
                            credentials: new Credentials(
                                accessKeyId: 'KEY',
                                secretAccessKey: 'SECRET',
                                sessionToken: 'TOKEN',
                                expiration: (float) (time() + 3600),
                            ),
                        )
                );
            },
        );

        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup([
            'aws.configFilePath' => $dir . '/config',
            'aws.sharedCredentialsFilePath' => $dir . '/credentials',
        ]);
        $setup->setCurrentProvider($provider);
        $provider->setup($setup);
        $setup->registrations()[0]['resolver']->resolveIdentity()->unwrap();

        $this->assertSame([[$expectedRegion, $expectedGlobal]], $factoryCalls);
    }

    /**
     * @return iterable<string, array{string, array<string, string>, string, bool}>
     */
    public static function endpointModeProvider(): iterable
    {
        yield 'no region uses us-east-1 regional' => ['', [], 'us-east-1', false];
        yield 'no region with legacy env uses us-east-1 global' => [
            '',
            ['AWS_STS_REGIONAL_ENDPOINTS' => 'legacy'],
            'us-east-1',
            true,
        ];
        yield 'no region with legacy profile uses us-east-1 global' => [
            "sts_regional_endpoints = legacy\n",
            [],
            'us-east-1',
            true,
        ];
        yield 'region from AWS_REGION is regional' => ['', ['AWS_REGION' => 'eu-west-2'], 'eu-west-2', false];
        yield 'region from profile is regional' => ["region = ap-south-1\n", [], 'ap-south-1', false];
        yield 'region with legacy is global' => [
            "region = ap-south-1\n",
            ['AWS_STS_REGIONAL_ENDPOINTS' => 'LEGACY'],
            'ap-south-1',
            true,
        ];
        yield 'region with regional mode is regional' => [
            "region = ap-south-1\n",
            ['AWS_STS_REGIONAL_ENDPOINTS' => 'regional'],
            'ap-south-1',
            false,
        ];
        yield 'region with unknown mode is regional' => [
            "region = ap-south-1\nsts_regional_endpoints = bogus\n",
            [],
            'ap-south-1',
            false,
        ];
        yield 'no region with unknown mode is regional' => ['', ['AWS_STS_REGIONAL_ENDPOINTS' => 'bogus'], 'us-east-1', false];
    }

    public function testDefaultStsClientNeverBuildsTheDefaultCredentialChain(): void
    {
        $method = new \ReflectionMethod(StsWebIdentityProvider::class, 'getStsClient');
        $client = $method->invoke(new StsWebIdentityProvider(), 'us-east-1', false);

        $this->assertInstanceOf(StsClient::class, $client);
        $credentials = $client->getConfig()->credentials;
        $this->assertInstanceOf(DefaultCredentialChain::class, $credentials);
        $this->assertNull((new \ReflectionProperty($credentials, 'chain'))->getValue($credentials));
    }

    private function makeTempDir(): string
    {
        $dir = sys_get_temp_dir() . '/aws-web-identity-test-' . bin2hex(random_bytes(6));
        mkdir($dir, 0777, true);
        return $dir;
    }

    private function makeTokenFile(string $contents): string
    {
        $path = sys_get_temp_dir() . '/aws-web-identity-token-' . bin2hex(random_bytes(6));
        file_put_contents($path, $contents);
        return $path;
    }
}
