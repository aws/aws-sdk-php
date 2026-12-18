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
use Aws\Core\Credentials\AwsCredentialSource;
use Aws\Core\Credentials\Provider\HttpCredentialProvider;
use Aws\Core\Credentials\Provider\EnvCredentialProvider;
use Aws\Services\Sts\StsClientConfig;
use Aws\Tests\Core\Credentials\Utils\MissingChainProvider;
use Aws\Tests\Core\Credentials\Utils\SimulatedResolver;
use Aws\Tests\Core\Credentials\Utils\SpecificationCaseFixture;
use Aws\Tests\Utils\Http\MockHttpClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\BearerToken;
use Smithy\Auth\ChainIdentityProviderInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityChain;
use Smithy\Auth\IdentityChainInterface;
use Smithy\Auth\IdentityInterface;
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

        // The profile has no usable source, so the assume-role provider fails
        // assembly; its message shows the default chain selected it.
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid source profile missing: does not exist');

        new AwsCredentialChain(properties: [
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $dir . '/credentials',
            AwsCredentialChainContext::CONFIG_FILE_PATH => $dir . '/config',
        ]);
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
        $this->assertSame('ProfileStaticKeys', $chain->getLastResolvedMetadata()?->providerName);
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
        $this->assertSame('ProfileSessionKeys', $chain->getLastResolvedMetadata()?->providerName);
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
        $this->assertSame('ProfileCredentialProcess', $chain->getLastResolvedMetadata()?->providerName);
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

    public function testStaticKeysWinOverCredentialProcessInTheSameProfile(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents(
            $dir . '/credentials',
            "[default]\naws_access_key_id = FILE\naws_secret_access_key = SECRET\ncredential_process = "
                . $this->processCommand('PROC') . "\n"
        );

        $this->assertSame('FILE', $this->fileChain($dir)->resolveIdentity()->unwrap()->getAccessKeyId());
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

    public function testConfigFileProcessResolvesWhenTheProfileHasNoKeys(): void
    {
        $dir = $this->makeTempDir();
        file_put_contents(
            $dir . '/config',
            "[default]\naws_access_key_id = CONFIG\ncredential_process = "
                . $this->processCommand('PROC') . "\n"
        );

        $this->assertSame('PROC', $this->fileChain($dir)->resolveIdentity()->unwrap()->getAccessKeyId());
    }

    public function testExplicitRegistryCanInstallCustomProviders(): void
    {
        $registry = (new AwsCredentialProviderRegistry())->withProvider(
            new class implements ChainIdentityProviderInterface {
                public function name(): string { return 'custom'; }
                public function ordering(): OrderingConstraint { return OrderingConstraint::standard('ENVIRONMENT'); }
                public function featureIds(): array { return ['x']; }
                public function setup(string $identityType, ChainSetup $setup): void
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

                        public function isInvalidationSupported(): bool
                        {
                            return false;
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

    public function testEnvironmentSnapshotDoesNotSupportInvalidation(): void
    {
        putenv('AWS_ACCESS_KEY_ID=AKID');
        putenv('AWS_SECRET_ACCESS_KEY=SECRET');

        $chain = new AwsCredentialChain();
        $identity = $chain->resolveIdentity()->unwrap();

        putenv('AWS_SECRET_ACCESS_KEY=NEW_SECRET');
        $chain->invalidate($identity);

        $this->assertSame($identity, $chain->resolveIdentity()->unwrap());
        $this->assertFalse($chain->isInvalidationSupported());
        $this->assertSame(AwsCredentialsIdentityInterface::class, $chain->identityType());
    }

    public function testChainReadsTheInjectedEnvironment(): void
    {
        putenv('AWS_ACCESS_KEY_ID=PROCESS');
        putenv('AWS_SECRET_ACCESS_KEY=SECRET');
        $env = ['AWS_ACCESS_KEY_ID' => 'INJECTED', 'AWS_SECRET_ACCESS_KEY' => 'SECRET'];

        $chain = new AwsCredentialChain(
            new AwsCredentialProviderRegistry([new EnvCredentialProvider()]),
            getenv: static fn(string $name): ?string => $env[$name] ?? null
        );

        $this->assertSame('INJECTED', $chain->resolveIdentity()->unwrap()->getAccessKeyId());
        $this->assertSame(['Environment'], $chain->getInner()->getLastProvidersTried());
    }

    public function testUnclaimedDetectedSlotsNameTheMissingModule(): void
    {
        $env = [
            'AWS_WEB_IDENTITY_TOKEN_FILE' => '/token',
            'AWS_ROLE_ARN' => 'arn:aws:iam::123456789012:role/demo',
        ];
        $chain = new AwsCredentialChain(
            new AwsCredentialProviderRegistry([new EnvCredentialProvider()]),
            getenv: static fn(string $name): ?string => $env[$name] ?? null
        );

        $this->assertSame(
            'No AWS credentials were found. No credential sources were available.'
                . " Detected WEB_IDENTITY_TOKEN_ENV credentials; add 'aws-sdk/credentials' to your dependencies.",
            $chain->resolveIdentity()->error
        );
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
            new HttpCredentialProvider($httpClient),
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
            new HttpCredentialProvider($httpClient),
        ]));

        $first = $chain->resolveIdentity()->unwrap();
        $second = $chain->resolveIdentity()->unwrap();
        $third = $chain->resolveIdentity()->unwrap();

        $this->assertSame($first, $second);
        $this->assertSame($first, $third);
        $this->assertSame(2, $httpClient->sendCallCount);
    }

    /**
     * Run one case of the modular credential chains specification suite.
     *
     * @param array<string, mixed> $input
     * @param array<string, mixed> $expected
     */
    #[DataProvider('specificationCases')]
    public function testSpecificationCase(array $input, array $expected): void
    {
        if (isset($input['clientIdentityResolver'])) {
            /** @var array<string, mixed> $credentials */
            $credentials = $input['clientIdentityResolver'];
            $identity = SimulatedResolver::credentials($credentials);
            $this->assertNotNull($identity);
            $config = new StsClientConfig(region: 'us-east-1', credentials: $identity);
            $this->assertResolved($expected, $config->credentials->resolveIdentity()->unwrap());
            $this->assertNull($expected['selectedProvider']);

            return;
        }

        $fixture = new SpecificationCaseFixture($input, $this->makeTempDir());
        $identityType = ($input['identityType'] ?? '') === 'TokenIdentity'
            ? BearerToken::class
            : AwsCredentialsIdentityInterface::class;

        if (isset($expected['assemblyError'])) {
            $this->expectException(\InvalidArgumentException::class);
            $this->expectExceptionMessage(self::assemblyErrorMessage($expected['assemblyError']));
        }

        $chain = $identityType === BearerToken::class
            ? new IdentityChain(
                BearerToken::class,
                $fixture->tokenProviders(),
                AwsCredentialSource::slotOrder(),
                $fixture->properties(),
                $fixture->env()
            )
            : new AwsCredentialChain(
                new AwsCredentialProviderRegistry($fixture->providers()),
                $fixture->properties(),
                $fixture->env()
            );

        if (isset($expected['assembledOrder'])) {
            $inner = $chain instanceof AwsCredentialChain ? $chain->getInner() : $chain;
            $this->assertSame($expected['assembledOrder'], $inner->getAssembledProviders());
        }

        if (isset($expected['invalidationSupported'])) {
            $this->assertSame($expected['invalidationSupported'], $chain->isInvalidationSupported());
        }

        if (isset($input['invalidationIdentity'])) {
            /** @var array<string, mixed> $rejected */
            $rejected = $input['invalidationIdentity'];
            $identity = SimulatedResolver::credentials($rejected);
            $this->assertNotNull($identity);
            $chain->invalidate($identity);
            $this->assertSame($expected['invalidatedProviders'], $fixture->invalidations->names);
            foreach ($fixture->invalidations->identities as $received) {
                $this->assertSame($identity, $received);
            }

            return;
        }

        try {
            $result = $chain->resolveIdentity(['region' => 'us-east-1']);
        } catch (\RuntimeException $error) {
            $this->assertArrayHasKey('resolutionError', $expected, $error->getMessage());
            $this->assertResolutionError($expected['resolutionError'], $chain, $error->getMessage());

            return;
        }

        if (isset($expected['resolutionError'])) {
            $this->assertNull($result->identity);
            $this->assertResolutionError($expected['resolutionError'], $chain, (string) $result->error);

            return;
        }

        $this->assertNotNull($result->identity, (string) $result->error);
        $this->assertResolved($expected, $result->identity);
        $metadata = $chain->getLastResolvedMetadata();
        if (\array_key_exists('selectedProvider', $expected)) {
            $this->assertSame($expected['selectedProvider'], $metadata?->providerName);
        }

        if (isset($expected['featureIds'])) {
            $want = $expected['featureIds'];
            $got = $metadata->featureIds ?? [];
            sort($want);
            sort($got);
            $this->assertSame($want, $got);
        }

        if (isset($expected['assumeRoleCalls'])) {
            $this->assertSame($expected['assumeRoleCalls'], $fixture->assumeRoleCalls);
        }
    }

    /**
     * @return iterable<string, array{array<string, mixed>, array<string, mixed>}>
     */
    public static function specificationCases(): iterable
    {
        /** @var list<array{id: string, input: array<string, mixed>, expected: array<string, mixed>}> $cases */
        $cases = json_decode(
            (string) file_get_contents(__DIR__ . '/fixtures/modular-credential-chains-tests.json'),
            true,
            flags: JSON_THROW_ON_ERROR
        );

        foreach ($cases as $case) {
            yield 'case ' . $case['id'] => [$case['input'], $case['expected']];
        }
    }

    /**
     * @param array<string, mixed> $expected
     */
    private function assertResolved(array $expected, IdentityInterface $identity): void
    {
        /** @var array<string, ?string> $want */
        $want = $expected['resolved'];
        if (isset($want['token'])) {
            $this->assertInstanceOf(BearerToken::class, $identity);
            $this->assertSame($want['token'], $identity->getToken());

            return;
        }

        $this->assertInstanceOf(AwsCredentialsIdentityInterface::class, $identity);
        $this->assertSame($want['accessKeyId'], $identity->getAccessKeyId());
        $this->assertSame($want['secretAccessKey'], $identity->getSecretAccessKey());
        $this->assertSame($want['sessionToken'] ?? null, $identity->getSessionToken());
        $this->assertSame($want['accountId'] ?? null, $identity->getAccountId());
    }

    /**
     * @param array{providersTried: list<string>, moduleSuggestions: list<string>} $expected
     * @param IdentityChainInterface<IdentityInterface> $chain
     */
    private function assertResolutionError(
        array $expected,
        IdentityChainInterface $chain,
        string $message
    ): void
    {
        $this->assertInstanceOf(AwsCredentialChain::class, $chain);
        $this->assertSame($expected['providersTried'], $chain->getInner()->getLastProvidersTried());
        if ($expected['moduleSuggestions'] === []) {
            $this->assertStringNotContainsString('Detected ', $message);

            return;
        }

        foreach ($expected['moduleSuggestions'] as $token) {
            $this->assertStringContainsString(
                "add '" . self::packageFor($token) . "' to your dependencies",
                $message
            );
        }
    }

    private static function packageFor(string $moduleToken): string
    {
        return match ($moduleToken) {
            'sts', 'sso' => 'aws-sdk/credentials',
            default => 'aws-sdk/core',
        };
    }

    /**
     * @param array{reason: string, conflict?: string, detail?: string} $error
     */
    private static function assemblyErrorMessage(array $error): string
    {
        return match ($error['reason']) {
            'DuplicateProviderName' => 'Duplicate provider name registered: ' . ($error['conflict'] ?? ''),
            'DuplicateStandardSlot' => 'Multiple providers claim standard slot ' . ($error['conflict'] ?? ''),
            'CircularSourceProfile' => 'Source profile cycle: ' . ($error['detail'] ?? ''),
            'InvalidSourceProfile' => 'Invalid source profile ' . ($error['detail'] ?? '') . ':',
            'MissingSourceProvider' => 'Credential source ' . ($error['detail'] ?? '') . ' is not installed',
            default => throw new \LogicException('Unknown assembly error reason ' . $error['reason']),
        };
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
