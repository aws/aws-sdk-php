<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Client;

use Aws\Core\Client\AbstractAwsClientConfig;
use Aws\Core\Client\AwsClientConfigContext;
use Aws\Core\Client\AwsClientConfigResolver;
use Aws\Core\Credentials\AwsConfigFile;
use Aws\Core\Credentials\AwsCredentialChain;
use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsProfile;
use Aws\Core\Credentials\DefaultCredentialChain;
use Aws\Tests\Core\Client\Utils\NoopAwsClient;
use Aws\Tests\Core\Client\Utils\TestAbstractAwsClientConfigForClient;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Core\Integ\Retry\Utils\{
    TestInput,
    TestOperation
};
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\SigV4AuthScheme;
use Smithy\Auth\NoAuthScheme;
use Smithy\Client\Auth\StaticAuthSchemeResolver;
use Smithy\Client\Config\ConfigSources;
use Smithy\Client\Endpoint\EndpointResolverInterface;
use Smithy\Client\Endpoint\StaticEndpointResolver;
use Smithy\Client\Retry\StandardRetryStrategy;
use Smithy\Core\Endpoint\Endpoint;

#[CoversClass(AbstractAwsClientConfig::class)]
final class AbstractAwsClientConfigTest extends TestCase
{
    public function testEndpointBecomesEndpointRuleInput(): void
    {
        $config = $this->createConfig('https://endpoint.test');

        $this->assertSame(
            'https://endpoint.test',
            $config->context[
                EndpointResolverInterface::CONTEXT_PARAMETERS
            ]['Endpoint']
        );
        $this->assertSame(
            'https://a.test',
            $config->endpointResolver->resolveEndpoint(
                TestOperation::instance(),
                TestInput::create(),
                $config
            )->url
        );
    }

    public function testCopyKeepsEndpointRuleInput(): void
    {
        $copy = $this->createConfig('https://endpoint.test')
            ->withRegion('eu-west-1');

        $this->assertEquals(
            [
                'Endpoint' => 'https://endpoint.test',
                'Region' => 'eu-west-1',
                'UseFIPS' => false,
                'UseDualStack' => false,
            ],
            $copy->context[EndpointResolverInterface::CONTEXT_PARAMETERS]
        );
    }

    public function testEmptyEndpointAddsNoRuleInput(): void
    {
        $config = $this->createConfig('');

        $this->assertArrayNotHasKey(
            'Endpoint',
            $config->context[EndpointResolverInterface::CONTEXT_PARAMETERS]
        );
    }

    public function testWithEndpointResolverReplacesBuiltInResolver(): void
    {
        $custom = new StaticEndpointResolver(new Endpoint('https://custom.test'));

        $config = $this->createConfig('')->withEndpointResolver($custom);

        $this->assertSame($custom, $config->endpointResolver);
    }

    public function testConstructorEndpointResolverReplacesBuiltInResolver(): void
    {
        $custom = new StaticEndpointResolver(new Endpoint('https://custom.test'));

        $config = new TestAbstractAwsClientConfigForClient(
            region: 'us-east-1',
            credentials: new AwsCredentials('AKID', 'SECRET'),
            endpointResolver: $custom
        );

        $this->assertSame($custom, $config->endpointResolver);
    }

    public function testCustomEndpointResolverSurvivesLaterCopies(): void
    {
        $custom = new StaticEndpointResolver(new Endpoint('https://custom.test'));

        $copy = $this->createConfig('')
            ->withEndpointResolver($custom)
            ->withRegion('eu-west-1');

        $this->assertSame($custom, $copy->endpointResolver);
    }

    public function testCopyWithoutCustomResolverRebuildsBuiltInResolver(): void
    {
        $config = $this->createConfig('');

        $copy = $config->withRegion('eu-west-1');

        $this->assertNotSame($config->endpointResolver, $copy->endpointResolver);
        $this->assertSame(
            'https://a.test',
            $copy->endpointResolver->resolveEndpoint(
                TestOperation::instance(),
                TestInput::create(),
                $copy
            )->url
        );
    }

    public function testNoAuthClientNeverBuildsTheDefaultCredentialChain(): void
    {
        $http = (new MockHttpClient())->fallbackResponse('{}', 200);
        $config = new TestAbstractAwsClientConfigForClient(
            region: 'us-east-1',
            credentials: null,
            supportedAuthSchemes: [NoAuthScheme::instance()],
            authSchemeResolver: StaticAuthSchemeResolver::noAuth(),
            httpClient: $http
        );

        (new NoopAwsClient($config))->waitUntilPingReady();

        $this->assertNotNull($http->getLastRequest());
        $this->assertNotInstanceOf(AwsCredentialChain::class, $config->credentials);
        $this->assertInstanceOf(DefaultCredentialChain::class, $config->credentials);
        $this->assertNull(
            (new \ReflectionProperty($config->credentials, 'chain'))
                ->getValue($config->credentials)
        );
    }

    public function testSignedCallBuildsTheDefaultCredentialChainOnceAndReusesIt(): void
    {
        $this->withEnv(
            [
                'AWS_ACCESS_KEY_ID' => 'AKIALAZYTEST',
                'AWS_SECRET_ACCESS_KEY' => 'secret',
            ],
            function (): void {
                $http = (new MockHttpClient())->fallbackResponse('{}', 200);
                $config = new TestAbstractAwsClientConfigForClient(
                    region: 'us-east-1',
                    credentials: null,
                    supportedAuthSchemes: [new SigV4AuthScheme('test', 'us-east-1')],
                    authSchemeResolver: new StaticAuthSchemeResolver([SigV4AuthScheme::SCHEME_ID]),
                    httpClient: $http
                );
                $client = new NoopAwsClient($config);
                $property = new \ReflectionProperty($config->credentials, 'chain');
                $before = $property->getValue($config->credentials);
                $this->assertNull($before);

                $client->waitUntilPingReady();
                $chain = $property->getValue($config->credentials);
                $client->waitUntilPingReady();

                $this->assertInstanceOf(AwsCredentialChain::class, $chain);
                $this->assertSame($chain, $property->getValue($config->credentials));
                $this->assertStringContainsString(
                    'Credential=AKIALAZYTEST/',
                    $http->getLastRequest()?->getHeaderLine('Authorization') ?? ''
                );
            }
        );
    }

    public function testSignedCallWithoutCredentialsReportsNoCredentialsFound(): void
    {
        $this->withEnv(
            [
                'AWS_ACCESS_KEY_ID' => null,
                'AWS_SECRET_ACCESS_KEY' => null,
                'AWS_SESSION_TOKEN' => null,
                'AWS_SHARED_CREDENTIALS_FILE' => '/nonexistent/credentials',
                'AWS_CONFIG_FILE' => '/nonexistent/config',
                'AWS_EC2_METADATA_DISABLED' => 'true',
            ],
            function (): void {
                $config = new TestAbstractAwsClientConfigForClient(
                    region: 'us-east-1',
                    credentials: null,
                    httpClient: new MockHttpClient()
                );

                $result = $config->credentials->resolveIdentity();

                $this->assertNull($result->identity);
                $this->assertStringContainsString(
                    'No AWS credentials were found',
                    (string) $result->error
                );
            }
        );
    }

    public function testRegionPassedInCodeRecordsCode(): void
    {
        $this->withCleanEnv(function (): void {
            $config = new TestAbstractAwsClientConfigForClient(
                region: 'us-east-1',
                credentials: new AwsCredentials('AKID', 'SECRET'),
                context: $this->emptyFileContext()
            );

            $this->assertSame(
                ConfigSources::Code,
                $config->getConfigSource('region')
            );
        });
    }

    public function testRegionFromEnvironmentRecordsEnvironment(): void
    {
        $this->withCleanEnv(function (): void {
            $config = new TestAbstractAwsClientConfigForClient(
                credentials: new AwsCredentials('AKID', 'SECRET'),
                context: $this->emptyFileContext()
            );

            $this->assertSame('eu-west-1', $config->region);
            $this->assertSame(
                ConfigSources::Environment,
                $config->getConfigSource('region')
            );
        }, ['AWS_REGION' => 'eu-west-1']);
    }

    public function testRegionFromConfigFileRecordsConfigFile(): void
    {
        $this->withCleanEnv(function (): void {
            $file = $this->writeConfigFile(
                "[default]\nregion = ap-south-1\nretry_mode = standard\n"
                . "max_attempts = 5\n"
            );
            try {
                $config = new TestAbstractAwsClientConfigForClient(
                    credentials: new AwsCredentials('AKID', 'SECRET'),
                    context: $this->emptyFileContext($file)
                );

                $this->assertSame('ap-south-1', $config->region);
                $this->assertSame(
                    ConfigSources::ConfigFile,
                    $config->getConfigSource('region')
                );
                $this->assertSame(
                    ConfigSources::ConfigFile,
                    $config->getConfigSource('retryMode')
                );
                $this->assertSame(
                    ConfigSources::ConfigFile,
                    $config->getConfigSource('maxAttempts')
                );
            } finally {
                \unlink($file);
            }
        });
    }

    public function testSettingsWithoutAnySourceRecordDefault(): void
    {
        $this->withCleanEnv(function (): void {
            $config = new TestAbstractAwsClientConfigForClient(
                region: 'us-east-1',
                context: $this->emptyFileContext()
            );

            foreach ([
                'credentials',
                'userAgentAppId',
                'authSchemePreference',
                'retryMode',
                'maxAttempts',
                'requestChecksumCalculation',
                'responseChecksumValidation',
                'retryStrategy',
                'useFips',
                'useDualStack',
                'endpoint',
                'profile',
            ] as $key) {
                $this->assertSame(
                    ConfigSources::Default,
                    $config->getConfigSource($key),
                    $key
                );
            }
        });
    }

    public function testSettingsFromEnvironmentRecordEnvironment(): void
    {
        $this->withCleanEnv(function (): void {
            $config = new TestAbstractAwsClientConfigForClient(
                region: 'us-east-1',
                context: $this->emptyFileContext()
            );

            foreach ([
                'userAgentAppId',
                'authSchemePreference',
                'retryMode',
                'maxAttempts',
                'requestChecksumCalculation',
                'responseChecksumValidation',
                'profile',
            ] as $key) {
                $this->assertSame(
                    ConfigSources::Environment,
                    $config->getConfigSource($key),
                    $key
                );
            }
        }, [
            'AWS_SDK_UA_APP_ID' => 'app',
            'AWS_AUTH_SCHEME_PREFERENCE' => 'sigv4',
            'AWS_RETRY_MODE' => 'standard',
            'AWS_MAX_ATTEMPTS' => '3',
            'AWS_REQUEST_CHECKSUM_CALCULATION' => 'when_required',
            'AWS_RESPONSE_CHECKSUM_VALIDATION' => 'when_required',
            'AWS_PROFILE' => 'other',
        ]);
    }

    public function testSettingsPassedInCodeRecordCode(): void
    {
        $this->withCleanEnv(function (): void {
            $config = new TestAbstractAwsClientConfigForClient(
                region: 'us-east-1',
                credentials: new AwsCredentials('AKID', 'SECRET'),
                useFips: true,
                useDualStack: true,
                userAgentAppId: 'app',
                retryMode: 'standard',
                maxAttempts: 2,
                authSchemePreference: ['sigv4'],
                requestChecksumCalculation: 'when_required',
                responseChecksumValidation: 'when_required',
                retryStrategy: new StandardRetryStrategy(),
                endpoint: 'https://endpoint.test',
                context: $this->emptyFileContext() + [
                    AwsCredentialChainContext::PROFILE_NAME_OVERRIDE
                        => 'custom'
                ]
            );

            foreach ([
                'region',
                'credentials',
                'userAgentAppId',
                'authSchemePreference',
                'retryMode',
                'maxAttempts',
                'requestChecksumCalculation',
                'responseChecksumValidation',
                'retryStrategy',
                'useFips',
                'useDualStack',
                'endpoint',
                'profile',
            ] as $key) {
                $this->assertSame(
                    ConfigSources::Code,
                    $config->getConfigSource($key),
                    $key
                );
            }
        });
    }

    /**
     * Setting name, environment variable, valid environment value, config
     * file key, config file value and the value passed in code.
     *
     * @return array<string, array{0:string, 1:string, 2:string, 3:?string, 4:?string, 5:mixed}>
     */
    public static function envBackedSettingsProvider(): array
    {
        return [
            'region' => [
                'region', 'AWS_REGION', 'us-east-2', 'region', 'us-west-1',
                'us-west-2'
            ],
            'profile' => [
                'profile', 'AWS_PROFILE', 'default', null, null, null
            ],
            'userAgentAppId' => [
                'userAgentAppId', 'AWS_SDK_UA_APP_ID', 'env-app',
                'sdk_ua_app_id', 'file-app', 'code-app'
            ],
            'authSchemePreference' => [
                'authSchemePreference', 'AWS_AUTH_SCHEME_PREFERENCE',
                'sigv4', 'auth_scheme_preference', 'sigv4', ['sigv4']
            ],
            'retryMode' => [
                'retryMode', 'AWS_RETRY_MODE', 'standard', 'retry_mode',
                'standard', 'standard'
            ],
            'maxAttempts' => [
                'maxAttempts', 'AWS_MAX_ATTEMPTS', '3', 'max_attempts', '4',
                2
            ],
            'requestChecksumCalculation' => [
                'requestChecksumCalculation',
                'AWS_REQUEST_CHECKSUM_CALCULATION', 'when_required',
                'request_checksum_calculation', 'when_required',
                'when_required'
            ],
            'responseChecksumValidation' => [
                'responseChecksumValidation',
                'AWS_RESPONSE_CHECKSUM_VALIDATION', 'when_required',
                'response_checksum_validation', 'when_required',
                'when_required'
            ],
        ];
    }

    /**
     * @return array<string, array{0:string, 1:string, 2:string, 3:?string, 4:?string, 5:mixed}>
     */
    public static function settingsWithDefaultProvider(): array
    {
        $settings = self::envBackedSettingsProvider();
        unset($settings['region']);

        return $settings;
    }

    /**
     * @return array<string, array{0:string, 1:string, 2:string, 3:?string, 4:?string, 5:mixed}>
     */
    public static function settingsWithConfigFileProvider(): array
    {
        $settings = self::envBackedSettingsProvider();
        unset($settings['profile']);

        return $settings;
    }

    /**
     * @return array<string, array{0:string, 1:string, 2:string, 3:?string, 4:?string, 5:mixed}>
     */
    public static function settingsWithCodeProvider(): array
    {
        return self::settingsWithConfigFileProvider();
    }

    #[DataProvider('settingsWithDefaultProvider')]
    public function testEmptyEnvironmentValueWithoutFileValueRecordsDefault(
        string $key,
        string $envName
    ): void
    {
        $config = $this->createSnapshotConfig($key, [$envName => ''], []);

        $this->assertSame(ConfigSources::Default, $config->getConfigSource($key));
    }

    #[DataProvider('settingsWithConfigFileProvider')]
    public function testEmptyEnvironmentValueWithFileValueRecordsConfigFile(
        string $key,
        string $envName,
        string $envValue,
        string $fileKey,
        string $fileValue
    ): void
    {
        $config = $this->createSnapshotConfig(
            $key,
            [$envName => ''],
            [$fileKey => $fileValue]
        );

        $this->assertSame(ConfigSources::ConfigFile, $config->getConfigSource($key));
    }

    #[DataProvider('envBackedSettingsProvider')]
    public function testValidEnvironmentValueRecordsEnvironment(
        string $key,
        string $envName,
        string $envValue
    ): void
    {
        $config = $this->createSnapshotConfig($key, [$envName => $envValue], []);

        $this->assertSame(ConfigSources::Environment, $config->getConfigSource($key));
    }

    #[DataProvider('settingsWithCodeProvider')]
    public function testValueInCodeRecordsCodeOverEmptyEnvironmentValue(
        string $key,
        string $envName,
        string $envValue,
        ?string $fileKey,
        ?string $fileValue,
        mixed $codeValue
    ): void
    {
        $config = $this->createSnapshotConfig(
            $key,
            [$envName => ''],
            [$fileKey => $fileValue],
            [$key => $codeValue]
        );

        $this->assertSame(ConfigSources::Code, $config->getConfigSource($key));
    }

    /**
     * Build a config from a context snapshot that holds the given env and
     * profile values, so empty environment values reach the resolver.
     *
     * The region defaults to one in code unless `$key` is the region.
     *
     * @param array<string, string> $env
     * @param array<string, string|null> $profile
     * @param array<string, mixed> $code
     */
    private function createSnapshotConfig(
        string $key,
        array $env,
        array $profile,
        array $code = []
    ): TestAbstractAwsClientConfigForClient
    {
        $awsProfile = new AwsProfile(
            'default',
            \array_filter($profile, static fn($v) => $v !== null)
        );
        $context = new AwsClientConfigContext(
            env: $env,
            profileName: 'default',
            credentialsFilePath: null,
            configFilePath: null,
            profileFile: new AwsConfigFile(['default' => $awsProfile]),
            profile: $awsProfile
        );

        return new TestAbstractAwsClientConfigForClient(
            ...[
                ...($key === 'region' ? [] : ['region' => 'us-east-1']),
                ...$code,
                'context' => [AwsClientConfigResolver::CONTEXT_KEY => $context]
            ]
        );
    }

    public function testCopyKeepsSourcesAndWithMethodsRecordCode(): void
    {
        $this->withCleanEnv(function (): void {
            $config = new TestAbstractAwsClientConfigForClient(
                credentials: new AwsCredentials('AKID', 'SECRET'),
                context: $this->emptyFileContext()
            );

            $copy = $config->withUseFips(true)->withUserAgentAppId('app');

            $this->assertSame(
                ConfigSources::Environment,
                $copy->getConfigSource('region')
            );
            $this->assertSame(
                ConfigSources::Code,
                $copy->getConfigSource('useFips')
            );
            $this->assertSame(
                ConfigSources::Code,
                $copy->getConfigSource('userAgentAppId')
            );
            $this->assertSame(
                ConfigSources::Default,
                $copy->getConfigSource('maxAttempts')
            );
            $this->assertSame(
                ConfigSources::Environment,
                $config->getConfigSource('region')
            );
            $this->assertSame(
                ConfigSources::Code,
                $copy->withRegion('us-west-2')->getConfigSource('region')
            );
        }, ['AWS_REGION' => 'eu-west-1']);
    }

    public function testCredentialsEndpointRetryAndChecksumCopiesRecordSources(): void
    {
        $this->withCleanEnv(function (): void {
            $config = new TestAbstractAwsClientConfigForClient(
                region: 'us-east-1',
                context: $this->emptyFileContext()
            );

            $this->assertSame(
                ConfigSources::Code,
                $config->withCredentials(new AwsCredentials('AKID', 'SECRET'))
                    ->getConfigSource('credentials')
            );
            $this->assertSame(
                ConfigSources::Code,
                $config->withEndpointResolver(
                    new StaticEndpointResolver(new Endpoint('https://b.test'))
                )->getConfigSource('endpoint')
            );
            $this->assertSame(
                ConfigSources::Code,
                $config->withRetryStrategy(new StandardRetryStrategy())
                    ->getConfigSource('retryStrategy')
            );
            $this->assertSame(
                ConfigSources::Default,
                $config->withResolvedRetryStrategy(
                    new StandardRetryStrategy()
                )->getConfigSource('retryStrategy')
            );

            $checksum = $config
                ->withRequestChecksumCalculation('when_required')
                ->withResponseChecksumValidation('when_required');
            $this->assertSame(
                ConfigSources::Code,
                $checksum->getConfigSource('requestChecksumCalculation')
            );
            $this->assertSame(
                ConfigSources::Code,
                $checksum->getConfigSource('responseChecksumValidation')
            );

            $reset = $checksum
                ->withRequestChecksumCalculation(null)
                ->withResponseChecksumValidation(null);
            $this->assertSame(
                ConfigSources::Environment,
                $reset->getConfigSource('requestChecksumCalculation')
            );
            $this->assertSame(
                ConfigSources::Default,
                $reset->getConfigSource('responseChecksumValidation')
            );
        }, ['AWS_REQUEST_CHECKSUM_CALCULATION' => 'when_required']);
    }

    /**
     * @param array<string, string|null> $vars
     */
    private function withCleanEnv(
        callable $callback,
        array $vars = []
    ): void
    {
        $this->withEnv([
            'AWS_REGION' => null,
            'AWS_DEFAULT_REGION' => null,
            'AWS_PROFILE' => null,
            'AWS_SDK_UA_APP_ID' => null,
            'AWS_AUTH_SCHEME_PREFERENCE' => null,
            'AWS_RETRY_MODE' => null,
            'AWS_MAX_ATTEMPTS' => null,
            'AWS_REQUEST_CHECKSUM_CALCULATION' => null,
            'AWS_RESPONSE_CHECKSUM_VALIDATION' => null,
            ...$vars,
        ], $callback);
    }

    /**
     * Context that reads the given config file and no credentials file.
     *
     * @return array<string, mixed>
     */
    private function emptyFileContext(?string $configFile = null): array
    {
        $empty = $configFile ?? $this->writeConfigFile('');
        if ($configFile === null) {
            \register_shutdown_function(static fn() => @\unlink($empty));
        }

        return [
            AwsCredentialChainContext::CONFIG_FILE_PATH => $empty,
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $empty,
        ];
    }

    private function writeConfigFile(string $contents): string
    {
        $file = \tempnam(\sys_get_temp_dir(), 'aws-config-');
        \file_put_contents($file, $contents);

        return $file;
    }

    /**
     * @param array<string, string|null> $vars
     */
    private function withEnv(array $vars, callable $callback): void
    {
        $original = [];
        foreach ($vars as $name => $value) {
            $original[$name] = \getenv($name);
            $value === null ? \putenv($name) : \putenv("$name=$value");
        }

        try {
            $callback();
        } finally {
            foreach ($original as $name => $value) {
                $value === false ? \putenv($name) : \putenv("$name=$value");
            }
        }
    }

    private function createConfig(
        string $endpoint
    ): TestAbstractAwsClientConfigForClient
    {
        return new TestAbstractAwsClientConfigForClient(
            region: 'us-east-1',
            credentials: new AwsCredentials('AKID', 'SECRET'),
            endpoint: $endpoint
        );
    }
}
