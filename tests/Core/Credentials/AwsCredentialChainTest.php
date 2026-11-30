<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials;

use Aws\Core\Credentials\AwsCredentialChain;
use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsCredentialProviderRegistry;
use Aws\Core\Credentials\Provider\ContainerCredentialProvider;
use Aws\Tests\Core\Credentials\Utils\MissingChainProvider;
use Aws\Tests\Utils\Http\MockHttpClient;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\ChainIdentityProviderInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityResolverInterface;
use Smithy\Auth\IdentityResult;
use Smithy\Auth\OrderingConstraint;
use Smithy\Http\Message\Response;

final class AwsCredentialChainTest extends TestCase
{
    private const VARS = [
        'AWS_ACCESS_KEY_ID',
        'AWS_SECRET_ACCESS_KEY',
        'AWS_SESSION_TOKEN',
        'AWS_WEB_IDENTITY_TOKEN_FILE',
        'AWS_ROLE_ARN',
        'AWS_ROLE_SESSION_NAME',
        'AWS_REGION',
        'AWS_DEFAULT_REGION',
        'AWS_STS_REGIONAL_ENDPOINTS',
        'AWS_CONTAINER_CREDENTIALS_FULL_URI',
    ];

    /** @var array<string, string|false> */
    private array $originalEnv = [];

    protected function setUp(): void
    {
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

    public function testDefaultChainSnapshotsEnvironmentAtAssemblyTime(): void
    {
        putenv('AWS_ACCESS_KEY_ID=FIRST');
        putenv('AWS_SECRET_ACCESS_KEY=SECRET');
        putenv('AWS_SESSION_TOKEN=TOKEN');

        $chain = new AwsCredentialChain();

        putenv('AWS_ACCESS_KEY_ID=SECOND');

        $identity = $chain->resolveIdentity()->unwrap();

        $this->assertInstanceOf(AwsCredentialsIdentityInterface::class, $identity);
        $this->assertSame('FIRST', $identity->getAccessKeyId());
        $this->assertSame('SECRET', $identity->getSecretAccessKey());
        $this->assertSame('TOKEN', $identity->getSessionToken());
    }

    public function testDefaultChainTracksWinningProviderMetadata(): void
    {
        putenv('AWS_ACCESS_KEY_ID=AKID');
        putenv('AWS_SECRET_ACCESS_KEY=SECRET');

        $chain = new AwsCredentialChain();
        $chain->resolveIdentity()->unwrap();
        $metadata = $chain->getLastResolvedMetadata();

        $this->assertNotNull($metadata);
        $this->assertSame('Environment', $metadata->providerName);
        $this->assertSame(['g'], $metadata->featureIds);
    }

    public function testDefaultChainSelectsTheAssumeRoleProviderForARoleProfile(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents($dir . '/config', "[default]\nrole_arn = arn:aws:iam::123456789012:role/demo\nsource_profile = missing\n");

        $chain = new AwsCredentialChain(properties: [
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $dir . '/credentials',
            AwsCredentialChainContext::CONFIG_FILE_PATH => $dir . '/config',
        ]);

        // The profile has no usable source, so the assume-role provider fails
        // before any STS call; its message shows the default chain selected it.
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Source profile missing does not exist');

        $chain->resolveIdentity()->unwrap();
    }

    public function testDefaultChainResolvesStaticKeysFromSharedCredentialsFile(): void
    {
        $dir = $this->makeTempDir();
        $credentials = $dir . '/credentials';
        file_put_contents($credentials, "[default]\naws_access_key_id = AKID\naws_secret_access_key = SECRET\n");

        $chain = new AwsCredentialChain(properties: [
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $credentials,
            AwsCredentialChainContext::CONFIG_FILE_PATH => $dir . '/config',
        ]);

        $identity = $chain->resolveIdentity()->unwrap();

        $this->assertSame('AKID', $identity->getAccessKeyId());
        $this->assertSame('SECRET', $identity->getSecretAccessKey());
        $this->assertNull($identity->getSessionToken());
        $this->assertSame('Profile', $chain->getLastResolvedMetadata()?->providerName);
    }

    public function testDefaultChainResolvesSessionKeysFromSharedCredentialsFile(): void
    {
        $dir = $this->makeTempDir();
        $credentials = $dir . '/credentials';
        file_put_contents($credentials, "[default]\naws_access_key_id = AKID\naws_secret_access_key = SECRET\naws_session_token = TOKEN\n");

        $chain = new AwsCredentialChain(properties: [
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $credentials,
            AwsCredentialChainContext::CONFIG_FILE_PATH => $dir . '/config',
        ]);

        $identity = $chain->resolveIdentity()->unwrap();

        $this->assertSame('TOKEN', $identity->getSessionToken());
        $this->assertSame('Profile', $chain->getLastResolvedMetadata()?->providerName);
    }

    public function testDefaultChainResolvesCredentialProcessFromSelectedProfile(): void
    {
        $dir = $this->makeTempDir();
        $config = $dir . '/config';
        $script = $this->makeProcessScript(<<<'PHP'
<?php
echo json_encode([
    'Version' => 1,
    'AccessKeyId' => 'PROC',
    'SecretAccessKey' => 'SECRET',
    'SessionToken' => 'TOKEN',
]);
PHP);
        $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($script);
        file_put_contents($config, "[profile testing]\ncredential_process = {$command}\n");

        $chain = new AwsCredentialChain(properties: [
            AwsCredentialChainContext::CONFIG_FILE_PATH => $config,
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $dir . '/credentials',
            AwsCredentialChainContext::PROFILE_NAME_OVERRIDE => 'testing',
        ]);

        $identity = $chain->resolveIdentity()->unwrap();

        $this->assertSame('PROC', $identity->getAccessKeyId());
        $this->assertSame('Profile', $chain->getLastResolvedMetadata()?->providerName);
    }

    public function testEnvironmentKeysWinOverEveryProfileSource(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents(
            $dir . '/credentials',
            "[default]\naws_access_key_id = FILE\naws_secret_access_key = SECRET\ncredential_process = "
                . $this->processCommand('PROC') . "\n"
        );
        putenv('AWS_ACCESS_KEY_ID=ENV');
        putenv('AWS_SECRET_ACCESS_KEY=SECRET');

        $chain = $this->fileChain($dir);

        $this->assertSame('ENV', $chain->resolveIdentity()->unwrap()->getAccessKeyId());
        $this->assertSame('Environment', $chain->getLastResolvedMetadata()?->providerName);
    }

    public function testCredentialProcessWinsOverStaticKeysInTheSameProfile(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents(
            $dir . '/credentials',
            "[default]\naws_access_key_id = FILE\naws_secret_access_key = SECRET\ncredential_process = "
                . $this->processCommand('PROC') . "\n"
        );

        $this->assertSame('PROC', $this->fileChain($dir)->resolveIdentity()->unwrap()->getAccessKeyId());
    }

    public function testCredentialsFileKeysWinOverConfigFileKeysAndProcess(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents(
            $dir . '/credentials',
            "[default]\naws_access_key_id = CREDS\naws_secret_access_key = SECRET\n"
        );
        file_put_contents(
            $dir . '/config',
            "[default]\naws_access_key_id = CONFIG\naws_secret_access_key = SECRET\ncredential_process = "
                . $this->processCommand('PROC') . "\n"
        );

        $this->assertSame('CREDS', $this->fileChain($dir)->resolveIdentity()->unwrap()->getAccessKeyId());
    }

    public function testCredentialsFileProcessWinsOverConfigFileProcess(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents($dir . '/credentials', "[default]\ncredential_process = " . $this->processCommand('CREDS') . "\n");
        file_put_contents($dir . '/config', "[default]\ncredential_process = " . $this->processCommand('CONFIG') . "\n");

        $this->assertSame('CREDS', $this->fileChain($dir)->resolveIdentity()->unwrap()->getAccessKeyId());
    }

    public function testConfigFileProcessWinsOverConfigFileKeys(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents(
            $dir . '/config',
            "[default]\naws_access_key_id = CONFIG\naws_secret_access_key = SECRET\ncredential_process = "
                . $this->processCommand('PROC') . "\n"
        );

        $this->assertSame('PROC', $this->fileChain($dir)->resolveIdentity()->unwrap()->getAccessKeyId());
    }

    public function testExplicitRegistryCanInstallCustomProviders(): void
    {
        $registry = (new AwsCredentialProviderRegistry())->withProvider(
            new /** @implements ChainIdentityProviderInterface<AwsCredentialsIdentityInterface> */ class implements ChainIdentityProviderInterface {
                public function name(): string { return 'custom'; }
                public function ordering(): OrderingConstraint { return OrderingConstraint::standard('ENVIRONMENT'); }
                public function featureIds(): array { return ['x']; }
                public function setup(ChainSetup $setup): void
                {
                    $setup->addTerminalResolver(new /** @implements IdentityResolverInterface<AwsCredentialsIdentityInterface> */ class implements IdentityResolverInterface {
                        public function resolveIdentity(
                            array $properties = []
                        ): IdentityResult
                        {
                            return IdentityResult::success(
                                new AwsCredentials('CUSTOM', 'SECRET')
                            );
                        }

                        public function invalidate(
                            \Smithy\Auth\IdentityInterface
                                $rejectedIdentity
                        ): void
                        {
                        }
                    });
                }
            },
        );

        $chain = new AwsCredentialChain($registry);
        $identity = $chain->resolveIdentity()->unwrap();

        $this->assertSame('CUSTOM', $identity->getAccessKeyId());
        $this->assertSame('custom', $chain->getLastResolvedMetadata()?->providerName);
    }

    public function testNoCredentialsErrorNamesEachSourceTriedWithItsReason(): void
    {
        $chain = new AwsCredentialChain(new AwsCredentialProviderRegistry([
            new MissingChainProvider('first', 'ENVIRONMENT', 'variables are not set'),
            new MissingChainProvider('second', 'EC2_INSTANCE_METADATA', 'host is unreachable'),
        ]));

        $result = $chain->resolveIdentity();

        $this->assertNull($result->identity);
        $this->assertSame(
            'No AWS credentials were found. Sources tried: '
                . 'first: variables are not set; second: host is unreachable.',
            $result->error
        );
    }

    public function testNoCredentialsErrorSaysWhenADetectedSourceIsNotSupported(): void
    {
        $chain = new AwsCredentialChain(new AwsCredentialProviderRegistry([
            new MissingChainProvider('profile', 'SHARED_CONFIG', 'no keys', 'PROFILE_LOGIN'),
        ]));

        $this->assertSame(
            'No AWS credentials were found. Sources tried: profile: no keys.'
                . ' Detected PROFILE_LOGIN credentials; this source is not supported in this version.',
            $chain->resolveIdentity()->error
        );
    }

    public function testNoCredentialsErrorWithoutSourcesSaysNoneWereAvailable(): void
    {
        $result = (new AwsCredentialChain(new AwsCredentialProviderRegistry()))
            ->resolveIdentity();

        $this->assertSame(
            'No AWS credentials were found. No credential sources were available.',
            $result->error
        );
    }

    public function testInvalidateRefreshesMatchingAccessKeyAndRetainsMetadata(): void
    {
        putenv('AWS_ACCESS_KEY_ID=AKID');
        putenv('AWS_SECRET_ACCESS_KEY=SECRET');

        $chain = new AwsCredentialChain();
        $identity = $chain->resolveIdentity()->unwrap();
        $this->assertSame('SECRET', $identity->getSecretAccessKey());
        $this->assertNotNull($chain->getLastResolvedMetadata());

        putenv('AWS_SECRET_ACCESS_KEY=NEW_SECRET');
        $chain->invalidate(new AwsCredentials('AKID', 'REJECTED_SECRET'));

        $refreshed = $chain->resolveIdentity()->unwrap();
        $this->assertSame('NEW_SECRET', $refreshed->getSecretAccessKey());
        $this->assertNotNull($chain->getLastResolvedMetadata());
    }

    public function testInvalidateRefreshesRejectedContainerCredentials(): void
    {
        putenv('AWS_CONTAINER_CREDENTIALS_FULL_URI=http://127.0.0.1/credentials');

        $httpClient = new MockHttpClient();
        $httpClient->queueResponse(new Response(
            200,
            [],
            '{"AccessKeyId":"first","SecretAccessKey":"secret-1"}'
        ));
        $httpClient->queueResponse(new Response(
            200,
            [],
            '{"AccessKeyId":"second","SecretAccessKey":"secret-2"}'
        ));
        $chain = new AwsCredentialChain(new AwsCredentialProviderRegistry([
            new ContainerCredentialProvider($httpClient),
        ]));

        $first = $chain->resolveIdentity()->unwrap();
        $this->assertSame($first, $chain->resolveIdentity()->unwrap());
        $this->assertSame(1, $httpClient->sendCallCount);

        $chain->invalidate($first);

        $this->assertSame('second', $chain->resolveIdentity()->unwrap()->getAccessKeyId());
        $this->assertSame(2, $httpClient->sendCallCount);
    }

    public function testFailedRefreshInChainedProviderReturnsCachedCredentials(): void
    {
        putenv('AWS_CONTAINER_CREDENTIALS_FULL_URI=http://127.0.0.1/credentials');

        $nearExpiry = (new \DateTimeImmutable('+60 seconds', new \DateTimeZone('UTC')))
            ->format('Y-m-d\TH:i:s.v\Z');
        $httpClient = new MockHttpClient();
        $httpClient->queueResponse(new Response(
            200,
            [],
            sprintf('{"AccessKeyId":"first","SecretAccessKey":"s","Expiration":"%s"}', $nearExpiry)
        ));
        $httpClient->queueResponse(new Response(500, [], ''));
        $chain = new AwsCredentialChain(new AwsCredentialProviderRegistry([
            new ContainerCredentialProvider($httpClient),
        ]));

        $first = $chain->resolveIdentity()->unwrap();
        $second = $chain->resolveIdentity()->unwrap();
        $third = $chain->resolveIdentity()->unwrap();

        $this->assertSame($first, $second);
        $this->assertSame($first, $third);
        $this->assertSame(2, $httpClient->sendCallCount);
    }

    private function fileChain(string $dir): AwsCredentialChain
    {
        return new AwsCredentialChain(properties: [
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $dir . '/credentials',
            AwsCredentialChainContext::CONFIG_FILE_PATH => $dir . '/config',
        ]);
    }

    private function processCommand(string $accessKey): string
    {
        $script = $this->makeProcessScript(
            "<?php echo json_encode(['Version' => 1, 'AccessKeyId' => '{$accessKey}', 'SecretAccessKey' => 'SECRET']);"
        );

        return escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($script);
    }

    private function makeTempDir(): string
    {
        $dir = sys_get_temp_dir() . '/aws-chain-test-' . bin2hex(random_bytes(6));
        mkdir($dir, 0777, true);
        return $dir;
    }

    private function makeProcessScript(string $contents): string
    {
        $path = sys_get_temp_dir() . '/aws-chain-process-' . bin2hex(random_bytes(6)) . '.php';
        file_put_contents($path, $contents);
        return $path;
    }
}
