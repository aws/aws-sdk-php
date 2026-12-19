<?php
namespace Aws\Test\Credentials;

use Aws\Api\DateTimeResult;
use Aws\CacheInterface;
use Aws\Command;
use Aws\Credentials\AssumeRoleWithWebIdentityCredentialProvider;
use Aws\Credentials\CredentialProvider;
use Aws\Credentials\Credentials;
use Aws\Credentials\CredentialSources;
use Aws\Credentials\EcsCredentialProvider;
use Aws\Credentials\InstanceProfileProvider;
use Aws\Exception\CredentialsException;
use Aws\Exception\NoCredentialsException;
use Aws\Exception\NonRecoverableCredentialsException;
use Aws\Exception\NonRecoverableCredentialsExceptionInterface;
use Aws\History;
use Aws\LruArrayCache;
use Aws\Result;
use Aws\SSO\SSOClient;
use Aws\Sts\StsClient;
use Aws\Sts\Exception\StsException;
use Aws\Token\SsoTokenProvider;
use Aws\Test\Credentials\Utils\ScriptedSourceClosure;
use Aws\Test\UsesServiceTrait;
use GuzzleHttp\Promise;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;
use GuzzleHttp\Promise\PromiseInterface;

// Shadows time() within Aws\Credentials for the memoize() refresh-lifecycle
// tests via $_SERVER['aws_time'].
require_once __DIR__ . '/Utils/CredentialsClockOverride.php';

#[CoversClass(CredentialProvider::class)]
class CredentialProviderTest extends TestCase
{
    use UsesServiceTrait;

    /** @var array<string, string|false> */
    private array $originalEnv = [];

    /** @var list<string> */
    private array $tempDirs = [];

    private static string $standardIni = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = bar
aws_session_token = baz
EOT;

    /**
     * All env vars we snapshot & restore.
     * We do NOT clear HOME/HOMEDRIVE/HOMEPATH in setUp() (we only snapshot/restore them).
     */
    private const ENV_VARS_TO_TRACK = [
        'HOME',
        'AWS_ENDPOINT_URL_STS',
        'AWS_MAX_ATTEMPTS',
        'HOMEDRIVE',
        'HOMEPATH',
        CredentialProvider::ENV_KEY,
        CredentialProvider::ENV_SECRET,
        CredentialProvider::ENV_SESSION,
        CredentialProvider::ENV_PROFILE,
        CredentialProvider::ENV_ACCOUNT_ID,
        CredentialProvider::ENV_ARN,
        CredentialProvider::ENV_TOKEN_FILE,
        CredentialProvider::ENV_ROLE_SESSION_NAME,
        CredentialProvider::ENV_REGION,
        'AWS_CONTAINER_CREDENTIALS_RELATIVE_URI',
        'AWS_CONTAINER_CREDENTIALS_FULL_URI',
        'AWS_CONTAINER_AUTHORIZATION_TOKEN',
        'AWS_SDK_LOAD_NONDEFAULT_CONFIG',
        'AWS_WEB_IDENTITY_TOKEN_FILE',
        'AWS_ROLE_ARN',
        'AWS_ROLE_SESSION_NAME',
        'AWS_SHARED_CREDENTIALS_FILE',
        'AWS_CONFIG_FILE',
        'AWS_ACCESS_KEY_ID',
        'AWS_SECRET_ACCESS_KEY',
    ];

    /**
     * Only these are cleared in setUp(); HOME et al are left as-is unless a test sets them.
     */
    private const CREDENTIAL_ENV_VARS = [
        CredentialProvider::ENV_KEY,
        CredentialProvider::ENV_SECRET,
        CredentialProvider::ENV_SESSION,
        CredentialProvider::ENV_PROFILE,
        CredentialProvider::ENV_ACCOUNT_ID,
        CredentialProvider::ENV_ARN,
        CredentialProvider::ENV_TOKEN_FILE,
        CredentialProvider::ENV_ROLE_SESSION_NAME,
        CredentialProvider::ENV_REGION,
        'AWS_CONTAINER_CREDENTIALS_RELATIVE_URI',
        'AWS_CONTAINER_CREDENTIALS_FULL_URI',
        'AWS_CONTAINER_AUTHORIZATION_TOKEN',
        'AWS_SDK_LOAD_NONDEFAULT_CONFIG',
        'AWS_WEB_IDENTITY_TOKEN_FILE',
        'AWS_ROLE_ARN',
        'AWS_ROLE_SESSION_NAME',
        'AWS_SHARED_CREDENTIALS_FILE',
        'AWS_CONFIG_FILE',
        'AWS_ACCESS_KEY_ID',
        'AWS_SECRET_ACCESS_KEY',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        // Snapshot all tracked env vars (including HOME/HOMEDRIVE/HOMEPATH).
        foreach (self::ENV_VARS_TO_TRACK as $var) {
            $this->originalEnv[$var] = getenv($var);
        }

        // Start tests from a blank credential-related env
        foreach (self::CREDENTIAL_ENV_VARS as $var) {
            putenv("$var=");
            if (isset($_SERVER[$var])) {
                unset($_SERVER[$var]);
            }
        }
    }

    protected function tearDown(): void
    {
        // Restore ALL tracked env vars to their original values.
        foreach ($this->originalEnv as $key => $value) {
            if ($value !== false) {
                putenv("$key=$value");
                $_SERVER[$key] = $value; // keep $_SERVER mirror consistent when it exists
            } else {
                putenv("$key=");
                if (isset($_SERVER[$key])) {
                    unset($_SERVER[$key]);
                }
            }
        }
        $this->originalEnv = [];

        // Clean any temp dirs created during tests.
        foreach ($this->tempDirs as $dir) {
            if (is_dir($dir)) {
                $this->recursiveDelete($dir);
            }
        }
        $this->tempDirs = [];

        parent::tearDown();
    }

    /**
     * Create an isolated temp HOME with a `.aws` dir.
     * Sets HOME to the temp base dir and returns the `.aws` path.
     */
    private function createAwsHome(): string
    {
        $base = sys_get_temp_dir() . '/aws_test_' . uniqid('', true);
        $awsDir = $base . '/.aws';
        mkdir($awsDir, 0777, true);
        $this->tempDirs[] = $base;
        putenv('HOME=' . $base);
        $_SERVER['HOME'] = $base;
        return $awsDir;
    }

    /**
     * Writes a Login token cache file for the given session.
     */
    private function createLoginTokenCache(
        string $awsDir,
        string $loginSession,
        string $expiresIn,
        ?string $signInRegion = null
    ): string
    {
        $cacheDir = $awsDir . '/login/cache';
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0777, true);
        }
        $tokenFile = $cacheDir . '/' . hash('sha256', trim($loginSession)) . '.json';
        $token = [
            'accessToken' => [
                'accessKeyId' => 'testKey',
                'secretAccessKey' => 'testSecret',
                'sessionToken' => 'testToken',
                'accountId' => '123456789012',
                'expiresAt' => (new DateTimeResult($expiresIn))->format('Y-m-d\TH:i:s\Z')
            ],
            'tokenType' => 'aws_sigv4',
            'refreshToken' => 'testRefresh',
            'idToken' => 'testId',
            'clientId' => 'arn:aws:signin:::devtools/same-device',
            'dpopKey' => "-----BEGIN EC PRIVATE KEY-----\n"
                . "MHcCAQEEIFDZHUzOG1Pzq+6F0mjMlOSp1syN9LRPBuHMoCFXTcXhoAoGCCqGSM49\n"
                . "AwEHoUQDQgAE9qhj+KtcdHj1kVgwxWWWw++tqoh7H7UHs7oXh8jBbgF47rrYGC+t\n"
                . "djiIaHK3dBvvdE7MGj5HsepzLm3Kj91bqA==\n"
                . "-----END EC PRIVATE KEY-----"
        ];
        if ($signInRegion !== null) {
            $token['signInRegion'] = $signInRegion;
        }
        file_put_contents($tokenFile, json_encode($token));

        return $tokenFile;
    }

    private function createTempDir(string $prefix = 'aws_test_'): string
    {
        $dir = sys_get_temp_dir() . '/' . $prefix . uniqid('', true);
        mkdir($dir, 0777, true);
        $this->tempDirs[] = $dir;
        return $dir;
    }

    private function recursiveDelete(string $dir): void
    {
        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($it as $file) {
            $path = $file->getPathname();
            if ($file->isDir()) {
                @rmdir($path);
            } else {
                @unlink($path);
            }
        }
        @rmdir($dir);
    }

    private function createPersistentCredentialProvider(
        callable $provider,
        CacheInterface $cache,
        string $cacheKey
    ): callable
    {
        $method = (new \ReflectionClass(CredentialProvider::class))
            ->getMethod('cacheCredentials');
        $method->setAccessible(true);

        return $method->invoke(null, $provider, $cache, $cacheKey);
    }

    private function createDefaultRoleProfile(): void
    {
        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[source]
aws_access_key_id = foo
aws_secret_access_key = sourceSecret
[default]
role_arn = arn:aws:iam::012345678910:role/role_name
source_profile = source
role_session_name = foobar
EOT;
        file_put_contents($awsDir . '/credentials', $ini);
    }

    public function testCreatesFromCache(): void
    {
        $cache = new LruArrayCache();
        $key = __CLASS__ . 'credentialsCache';
        $saved = new Credentials('foo', 'bar', 'baz', PHP_INT_MAX, null, CredentialSources::STS_ASSUME_ROLE);
        $cache->set($key, $saved, $saved->getExpiration() - time());

        $explodingProvider = static function (): void {
            throw new \BadFunctionCallException('This should never be called');
        };

        $found = call_user_func(
            CredentialProvider::cache($explodingProvider, $cache, $key)
        )->wait();

        $this->assertSame($saved->getAccessKeyId(), $found->getAccessKeyId());
        $this->assertSame($saved->getSecretKey(), $found->getSecretKey());
        $this->assertEquals($saved->getSecurityToken(), $found->getSecurityToken());
        $this->assertEquals($saved->getExpiration(), $found->getExpiration());
    }

    public function testRefreshesCacheWhenCredsExpired(): void
    {
        $cache = new LruArrayCache();
        $key = __CLASS__ . 'credentialsCache';
        $saved = new Credentials('foo', 'bar', 'baz', time() - 1, null, CredentialSources::STS_ASSUME_ROLE);
        $cache->set($key, $saved);

        $timesCalled = 0;
        $recordKeepingProvider = static function () use (&$timesCalled): PromiseInterface {
            ++$timesCalled;
            return Create::promiseFor(new Credentials('foo', 'bar', 'baz', PHP_INT_MAX, null, CredentialSources::STS_ASSUME_ROLE));
        };

        call_user_func(
            CredentialProvider::cache($recordKeepingProvider, $cache, $key)
        )->wait();

        $this->assertSame(1, $timesCalled);
    }

    public function testPersistsToCache(): void
    {
        $cache = new LruArrayCache();
        $key = __CLASS__ . 'credentialsCache';
        $creds = new Credentials('foo', 'bar', 'baz', PHP_INT_MAX, null, CredentialSources::STS_ASSUME_ROLE);

        $timesCalled = 0;
        $volatileProvider = static function () use ($creds, &$timesCalled): PromiseInterface {
            if (0 === $timesCalled) {
                ++$timesCalled;
                return Create::promiseFor($creds);
            }
            throw new \BadFunctionCallException('I was called too many times!');
        };

        for ($i = 0; $i < 10; $i++) {
            $found = call_user_func(
                CredentialProvider::cache($volatileProvider, $cache, $key)
            )->wait();
        }

        $this->assertSame(1, $timesCalled);
        $this->assertCount(1, $cache);
        $this->assertSame($creds->getAccessKeyId(), $found->getAccessKeyId());
        $this->assertSame($creds->getSecretKey(), $found->getSecretKey());
        $this->assertEquals($creds->getSecurityToken(), $found->getSecurityToken());
        $this->assertEquals($creds->getExpiration(), $found->getExpiration());
    }

    public function testPersistentCacheAllowsAdvisoryRefresh(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $cache = new LruArrayCache();
        $key = __METHOD__;
        $saved = new Credentials('saved', 'secret', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE);
        $fresh = new Credentials('fresh', 'secret', null, $now + 7200, null, CredentialSources::STS_ASSUME_ROLE);
        $cache->set($key, $saved, 0);
        $calls = 0;
        $source = static function () use (&$calls, $fresh): PromiseInterface {
            $calls++;
            return Create::promiseFor($fresh);
        };
        $provider = CredentialProvider::memoize(
            $this->createPersistentCredentialProvider($source, $cache, $key)
        );

        try {
            $this->assertSame($saved, $provider()->wait());
            $this->assertSame(0, $calls);

            $_SERVER['aws_time'] = $now + 2800;
            $this->assertSame($fresh, $provider()->wait());
            $this->assertSame(1, $calls);
            $this->assertSame($fresh, $cache->get($key));
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testPersistentCacheIgnoresExpiredStoredCredentials(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $cache = new LruArrayCache();
        $key = __METHOD__;
        $saved = new Credentials('saved', 'secret', null, $now - 1, null, CredentialSources::STS_ASSUME_ROLE);
        $cache->set($key, $saved, 0);
        $calls = 0;
        $source = static function () use (&$calls): PromiseInterface {
            $calls++;
            return Create::rejectionFor(new CredentialsException('source down'));
        };
        $provider = CredentialProvider::memoize(
            $this->createPersistentCredentialProvider($source, $cache, $key)
        );

        try {
            // The stored credentials expired, so the source is called. Its
            // failure is raised because nothing usable is cached.
            try {
                $provider()->wait();
                $this->fail('Expected NoCredentialsException.');
            } catch (NoCredentialsException $e) {
                $this->assertSame(1, $calls);
            }
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testPersistentCacheStoresCredentialsUntilTheyExpire(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $cache = $this->getMockBuilder(CacheInterface::class)->getMock();
        $key = __METHOD__;
        $fresh = new Credentials('fresh', 'secret', null, $now + 900, null, CredentialSources::STS_ASSUME_ROLE);
        $cache->method('get')->willReturn(null);
        $cache->expects($this->once())
            ->method('set')
            ->with($key, $fresh, $this->callback(static function ($ttl): bool {
                // time() can tick between the fetch and set().
                return $ttl > 0 && $ttl <= 900;
            }));
        $provider = CredentialProvider::memoize(
            $this->createPersistentCredentialProvider(
                static function () use ($fresh): PromiseInterface {
                    return Create::promiseFor($fresh);
                },
                $cache,
                $key
            )
        );

        try {
            $this->assertSame($fresh, $provider()->wait());
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testPersistentCacheDoesNotStoreExpiredRefreshResponse(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $cache = new LruArrayCache();
        $key = __METHOD__;
        $saved = new Credentials('saved', 'secret', null, $now + 30, null, CredentialSources::STS_ASSUME_ROLE);
        $expired = new Credentials('expired', 'secret', null, $now + 10, null, CredentialSources::STS_ASSUME_ROLE);
        $cache->set($key, $saved, 0);
        $pending = new Promise\Promise();
        $source = static function () use ($pending): PromiseInterface {
            return $pending;
        };
        $provider = CredentialProvider::memoize(
            $this->createPersistentCredentialProvider($source, $cache, $key)
        );
        set_error_handler(static function (): bool { return true; }, E_USER_WARNING);

        try {
            $this->assertSame($saved, $provider()->wait());
            $refresh = $provider();
            $_SERVER['aws_time'] = $now + 20;
            $pending->resolve($expired);

            $this->assertSame($saved, $refresh->wait());
            $this->assertSame($saved, $cache->get($key));
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    public function testPersistentCacheDoesNotStoreExpiredInitialCredentials(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $cache = new LruArrayCache();
        $key = __METHOD__;
        $expired = new Credentials('expired', 'secret', null, $now - 1, null, CredentialSources::STS_ASSUME_ROLE);
        $source = static function () use ($expired): PromiseInterface {
            return Create::promiseFor($expired);
        };
        $provider = CredentialProvider::memoize(
            $this->createPersistentCredentialProvider($source, $cache, $key)
        );

        try {
            // The SEP requires returning an expired initial response. Storing it
            // would hand expired credentials to the next process.
            $this->assertSame($expired, $provider()->wait());
            $this->assertNull($cache->get($key));
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testPersistentCacheSeedsAnotherProvider(): void
    {
        $cache = new LruArrayCache();
        $key = __METHOD__;
        $credentials = new Credentials(
            'shared',
            'secret',
            null,
            time() + 3600
        );
        $sourceCalls = 0;
        $source = static function () use (&$sourceCalls, $credentials): PromiseInterface {
            $sourceCalls++;
            return Create::promiseFor($credentials);
        };
        $first = CredentialProvider::memoize(
            $this->createPersistentCredentialProvider($source, $cache, $key)
        );
        $second = CredentialProvider::memoize(
            $this->createPersistentCredentialProvider(
                static function (): void {
                    throw new \BadFunctionCallException(
                        'The second source should not be called.'
                    );
                },
                $cache,
                $key
            )
        );

        $this->assertSame($credentials, $first()->wait());
        $this->assertSame($credentials, $second()->wait());
        $this->assertSame(1, $sourceCalls);
    }

    public function testCreatesFromEnvironmentVariables(): void
    {
        putenv(CredentialProvider::ENV_KEY . '=abc');
        putenv(CredentialProvider::ENV_SECRET . '=123');
        putenv(CredentialProvider::ENV_SESSION . '=456');
        $testAccountId = 'foo';
        putenv(CredentialProvider::ENV_ACCOUNT_ID . "=$testAccountId");

        $creds = call_user_func(CredentialProvider::env())->wait();
        $this->assertSame('abc', $creds->getAccessKeyId());
        $this->assertSame('123', $creds->getSecretKey());
        $this->assertSame('456', $creds->getSecurityToken());
        $this->assertSame($testAccountId, $creds->getAccountId());
    }

    public function testCreatesFromEnvironmentVariablesNullToken(): void
    {
        putenv(CredentialProvider::ENV_KEY . '=abc');
        putenv(CredentialProvider::ENV_SECRET . '=123');
        putenv(CredentialProvider::ENV_SESSION . '');

        $creds = call_user_func(CredentialProvider::env())->wait();
        $this->assertSame('abc', $creds->getAccessKeyId());
        $this->assertSame('123', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
    }

    #[DataProvider('iniFileProvider')]
    public function testCreatesFromIniFile(
        string $iniFile,
        Credentials $expectedCreds
    ): void
    {
        $awsDir = $this->createAwsHome();
        file_put_contents($awsDir . '/credentials', $iniFile);

        $creds = call_user_func(CredentialProvider::ini('default'))->wait();
        $this->assertEquals($expectedCreds->toArray(), $creds->toArray());
    }

    public static function iniFileProvider(): array
    {
        $credentials = new Credentials(
            'foo',
            'bar', 'baz',
            null,
            null,
            CredentialSources::PROFILE
        );
        $testAccountId = 'foo';
        $credentialsWithAccountId = new Credentials(
            'foo',
            'bar',
            'baz',
            null,
            $testAccountId,
            CredentialSources::PROFILE
        );
        $credentialsWithEquals = new Credentials(
            'foo',
            'bar',
            'baz=', null,
            null, CredentialSources::PROFILE
        );

        $standardIni = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = bar
aws_session_token = baz
EOT;
        $oldIni = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = bar
aws_security_token = baz
EOT;
        $mixedIni = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = bar
aws_session_token = baz
aws_security_token = fizz
EOT;
        $standardWithEqualsIni = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = bar
aws_session_token = baz=
EOT;
        $standardWithEqualsQuotedIni = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = bar
aws_session_token = "baz="
EOT;
        $standardIniWithAccountId = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = bar
aws_session_token = baz
aws_account_id = $testAccountId
EOT;

        return [
            [$standardIni, $credentials],
            [$oldIni, $credentials],
            [$mixedIni, $credentials],
            [$standardWithEqualsIni, $credentialsWithEquals],
            [$standardWithEqualsQuotedIni, $credentialsWithEquals],
            [$standardIniWithAccountId, $credentialsWithAccountId],
        ];
    }

    public function testUsesIniWithUseAwsConfigFileTrue(): void
    {
        $awsDir = $this->createAwsHome();
        file_put_contents($awsDir . '/credentials', self::$standardIni);

        $expectedCreds = [
            "key" => "foo",
            "secret" => "bar",
            "token" => "baz",
            "expires" => null,
            "accountId" => null,
            'source' => CredentialSources::PROFILE
        ];

        $creds = call_user_func(
            CredentialProvider::defaultProvider(['use_aws_shared_config_files' => true])
        )->wait();
        $this->assertEquals($expectedCreds, $creds->toArray());
    }

    public function testIgnoresIniWithUseAwsConfigFileFalse(): void
    {
        $this->expectExceptionMessage(
            "Error retrieving credentials from the instance profile metadata service"
        );
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        file_put_contents($awsDir . '/credentials', self::$standardIni);

        call_user_func(
            CredentialProvider::defaultProvider(['use_aws_shared_config_files' => false])
        )->wait();
    }

    public function testEnsuresIniFileIsValid(): void
    {
        $this->expectExceptionMessage("Invalid credentials file:");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        file_put_contents($awsDir . '/credentials', "wef \n=\nwef");

        @call_user_func(CredentialProvider::ini())->wait();
    }

    public function testEnsuresIniFileExists(): void
    {
        $this->expectException(\Aws\Exception\CredentialsException::class);

        // Point HOME to a non-existent path (no .aws there)
        putenv('HOME=/does/not/exist');
        $_SERVER['HOME'] = '/does/not/exist';

        call_user_func(CredentialProvider::ini())->wait();
    }

    public function testEnsuresProfileIsNotEmpty(): void
    {
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = "[default]\naws_access_key_id = foo\naws_secret_access_key = baz\n[foo]";
        file_put_contents($awsDir . '/credentials', $ini);

        call_user_func(CredentialProvider::ini('foo'))->wait();
    }

    public function testEnsuresFileIsNotEmpty(): void
    {
        $this->expectExceptionMessage("'foo' not found in");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        file_put_contents($awsDir . '/credentials', '');

        call_user_func(CredentialProvider::ini('foo'))->wait();
    }

    public function testIniDoesNotAddConfigProfilePrefix(): void
    {
        $this->expectExceptionMessage("'foo' not found in");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[profile foo]
aws_access_key_id = foo
aws_secret_access_key = baz
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        call_user_func(CredentialProvider::ini('foo'))->wait();
    }

    public function testIniDoesNotRemoveConfigProfilePrefix(): void
    {
        $this->expectExceptionMessage("'profile foo' not found in");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[foo]
aws_access_key_id = foo
aws_secret_access_key = baz
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        call_user_func(CredentialProvider::ini('profile foo'))->wait();
    }

    public function testProcessDoesNotRemoveConfigProfilePrefix(): void
    {
        $this->expectExceptionMessage("'profile foo' not found in");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[foo]
aws_access_key_id = foo
aws_secret_access_key = baz
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        call_user_func(CredentialProvider::process('profile foo'))->wait();
    }

    public function testCreatesFromProcessCredentialProvider(): void
    {
        $awsDir = $this->createAwsHome();
        if (PHP_OS_FAMILY === 'Windows') {
            $ini = <<<EOT
[foo]
credential_process = echo {"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1}
EOT;
        } else {
            $ini = <<<EOT
[foo]
credential_process = echo '{"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1}'
EOT;
        }

        file_put_contents($awsDir . '/credentials', $ini);

        $creds = call_user_func(CredentialProvider::process('foo'))->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('bar', $creds->getSecretKey());
    }

    public function testCreatesFromProcessCredentialProviderWithAccountId(): void
    {
        $testAccountId = 'foo';
        $awsDir = $this->createAwsHome();
        if (PHP_OS_FAMILY === 'Windows') {
            $ini = <<<EOT
[foo]
credential_process = echo {"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1,"AccountId":"$testAccountId"}
EOT;
        } else {
            $ini = <<<EOT
[foo]
credential_process = echo '{"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1,"AccountId":"$testAccountId"}'
EOT;
        }

        file_put_contents($awsDir . '/credentials', $ini);

        $creds = call_user_func(CredentialProvider::process('foo'))->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('bar', $creds->getSecretKey());
        $this->assertSame($testAccountId, $creds->getAccountId());
    }

    public function testCreatesFromProcessCredentialWithFilename(): void
    {
        $awsDir = $this->createAwsHome();
        if (PHP_OS_FAMILY === 'Windows') {
            $ini = <<<EOT
[baz]
credential_process = echo {"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1}
EOT;
        } else {
            $ini = <<<EOT
[baz]
credential_process = echo '{"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1}'
EOT;
        }

        file_put_contents($awsDir . '/mycreds', $ini);

        $creds = call_user_func(CredentialProvider::process('baz', $awsDir . '/mycreds'))->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('bar', $creds->getSecretKey());
    }

    public function testCreatesFromProcessCredentialWithFilenameParameterOverSharedFilename(): void
    {
        $awsDir = $this->createAwsHome();
        if (PHP_OS_FAMILY === 'Windows') {
            $ini = <<<EOT
[baz]
credential_process = echo {"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1}
EOT;
        } else {
            $ini = <<<EOT
[baz]
credential_process = echo '{"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1}'
EOT;
        }

        file_put_contents($awsDir . '/mycreds', $ini);
        putenv("AWS_SHARED_CREDENTIALS_FILE={$awsDir}/badfilename");

        $creds = call_user_func(
            CredentialProvider::process('baz', $awsDir . '/mycreds')
        )->wait();
        $this->assertEquals('foo', $creds->getAccessKeyId());
        $this->assertEquals('bar', $creds->getSecretKey());
    }

    public function testCreatesFromProcessCredentialWithSharedFilename(): void
    {
        $awsDir = $this->createAwsHome();
        if (PHP_OS_FAMILY === 'Windows') {
            $ini = <<<EOT
[baz]
credential_process = echo {"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1}
EOT;
        } else {
            $ini = <<<EOT
[baz]
credential_process = echo '{"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1}'
EOT;
        }

        file_put_contents($awsDir . '/mycreds', $ini);
        putenv("AWS_SHARED_CREDENTIALS_FILE={$awsDir}/mycreds");

        $creds = call_user_func(CredentialProvider::process('baz'))->wait();
        $this->assertEquals('foo', $creds->getAccessKeyId());
        $this->assertEquals('bar', $creds->getSecretKey());
    }

    public function testCreatesFromIniCredentialWithSharedFilename(): void
    {
        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[baz]
[default]
aws_access_key_id = foo
aws_secret_access_key = bar
EOT;
        file_put_contents($awsDir . '/mycreds', $ini);
        putenv("AWS_SHARED_CREDENTIALS_FILE={$awsDir}/mycreds");

        $creds = call_user_func(CredentialProvider::ini('default'))->wait();
        $this->assertEquals('foo', $creds->getAccessKeyId());
        $this->assertEquals('bar', $creds->getSecretKey());
    }

    public function testCreatesFromIniCredentialWithDefaultProvider(): void
    {
        $testAccountId = 'foo';
        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[baz]
[default]
aws_access_key_id = foo
aws_secret_access_key = bar
aws_account_id = $testAccountId
EOT;
        file_put_contents($awsDir . '/mycreds', $ini);
        putenv("AWS_SHARED_CREDENTIALS_FILE={$awsDir}/mycreds");

        $creds = call_user_func(CredentialProvider::defaultProvider([]))->wait();
        $this->assertEquals('foo', $creds->getAccessKeyId());
        $this->assertEquals('bar', $creds->getSecretKey());
        $this->assertEquals($testAccountId, $creds->getAccountId());
    }

    public function testCreatesTemporaryFromProcessCredential(): void
    {
        $awsDir = $this->createAwsHome();
        $expiration = new DateTimeResult("+1 hour");
        $expires = $expiration->getTimestamp();

        if (PHP_OS_FAMILY === 'Windows') {
            $ini = <<<EOT
[foo]
credential_process = echo {"AccessKeyId":"foo","SecretAccessKey":"bar","SessionToken":"baz","Expiration":"$expiration","Version":1}
EOT;
        } else {
            $ini = <<<EOT
[foo]
credential_process = echo '{"AccessKeyId":"foo","SecretAccessKey":"bar","SessionToken":"baz","Expiration":"$expiration","Version":1}'
EOT;
        }

        file_put_contents($awsDir . '/credentials', $ini);

        $creds = call_user_func(CredentialProvider::process('foo'))->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('bar', $creds->getSecretKey());
        $this->assertSame('baz', $creds->getSecurityToken());
        $this->assertSame($expires, $creds->getExpiration());
    }

    public function testEnsuresProcessCredentialIsPresent(): void
    {
        $this->expectExceptionMessage("No credential_process present in INI profile");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = baz
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        call_user_func(CredentialProvider::process())->wait();
    }

    public function testEnsuresProcessCredentialVersion(): void
    {
        $this->expectExceptionMessage("credential_process does not return Version == 1");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        if (PHP_OS_FAMILY === 'Windows') {
            $ini = <<<EOT
[default]
credential_process = echo {"AccessKeyId":"foo","SecretAccessKey":"bar","Version":2}
EOT;
        } else {
            $ini = <<<EOT
[default]
credential_process = echo '{"AccessKeyId":"foo","SecretAccessKey":"bar","Version":2}'
EOT;
        }

        file_put_contents($awsDir . '/credentials', $ini);

        call_user_func(CredentialProvider::process())->wait();
    }

    public function testEnsuresProcessCredentialsAreCurrent(): void
    {
        $this->expectExceptionMessage("credential_process returned expired credentials");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        if (PHP_OS_FAMILY === 'Windows') {
            $ini = <<<EOT
[default]
credential_process = echo {"AccessKeyId":"foo","SecretAccessKey":"bar","SessionToken":"baz","Version":1,"Expiration":"1970-01-01T00:00:00.000Z"}
EOT;
        } else {
            $ini = <<<EOT
[default]
credential_process = echo '{"AccessKeyId":"foo","SecretAccessKey":"bar","SessionToken":"baz","Version":1,"Expiration":"1970-01-01T00:00:00.000Z"}'
EOT;
        }

        file_put_contents($awsDir . '/credentials', $ini);

        call_user_func(CredentialProvider::process())->wait();
    }

    public function testEnsuresProcessCredentialsExpirationIsValid(): void
    {
        $this->expectExceptionMessage("credential_process returned invalid expiration");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        if (PHP_OS_FAMILY === 'Windows') {
            $ini = <<<EOT
[default]
credential_process = echo {"AccessKeyId":"foo","SecretAccessKey":"bar","SessionToken":"baz","Version":1,"Expiration":"invalid_date_format"}
EOT;
        } else {
            $ini = <<<EOT
[default]
credential_process = echo '{"AccessKeyId":"foo","SecretAccessKey":"bar","SessionToken":"baz","Version":1,"Expiration":"invalid_date_format"}'
EOT;
        }

        file_put_contents($awsDir . '/credentials', $ini);

        call_user_func(CredentialProvider::process())->wait();
    }

    public function testCreatesFromInstanceProfileProvider(): void
    {
        $p = CredentialProvider::instanceProfile();
        $this->assertInstanceOf(InstanceProfileProvider::class, $p);
        $this->assertTrue(
            $this->getPropertyValue($p, 'legacyStaticStability'),
            'a directly created IMDS provider keeps its own static stability'
        );
    }

    public function testDefaultProviderLeavesImdsStaticStabilityToMemoize(): void
    {
        $memoized = CredentialProvider::defaultProvider([
            'use_aws_shared_config_files' => false,
        ]);
        $chain = (new \ReflectionFunction($memoized))->getStaticVariables()['provider'];
        $links = (new \ReflectionFunction($chain))->getStaticVariables()['links'];
        $imds = array_values(array_filter(
            $links,
            fn($link): bool => $link instanceof InstanceProfileProvider
        ));

        $this->assertCount(1, $imds);
        $this->assertFalse($this->getPropertyValue($imds[0], 'legacyStaticStability'));
    }

    public function testMemoizeLeavesImdsStaticStabilityToMemoize(): void
    {
        $direct = CredentialProvider::instanceProfile();
        $memoized = CredentialProvider::memoize($direct);
        $wrapped = (new \ReflectionFunction($memoized))->getStaticVariables()['provider'];

        $this->assertInstanceOf(InstanceProfileProvider::class, $wrapped);
        $this->assertFalse(
            $this->getPropertyValue($wrapped, 'legacyStaticStability'),
            'memoize() owns static stability for a wrapped IMDS provider'
        );
        $this->assertTrue(
            $this->getPropertyValue($direct, 'legacyStaticStability'),
            'the caller\'s provider object is unchanged'
        );
    }

    public function testCreatesFromEcsCredentialProvider(): void
    {
        $p = CredentialProvider::ecsCredentials();
        $this->assertInstanceOf(EcsCredentialProvider::class, $p);
    }

    public function testCreatesFromRoleArn(): void
    {
        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = defaultSecret
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
source_profile = default
role_session_name = foobar
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        $result = [
            'Credentials' => [
                'AccessKeyId' => 'foo',
                'SecretAccessKey' => 'assumedSecret',
                'SessionToken' => null,
                'Expiration' => DateTimeResult::fromEpoch(time() + 10)
            ],
        ];

        $sts = $this->getTestClient('Sts');
        $this->addMockResults($sts, [new Result($result)]);

        $history = new History();
        $sts->getHandlerList()->appendSign(\Aws\Middleware::history($history));

        $config = ['stsClient' => $sts];
        $creds = call_user_func(CredentialProvider::ini('assume', null, $config))->wait();

        $body = (string)$history->getLastRequest()->getBody();
        $this->assertStringContainsString('RoleSessionName=foobar', $body);
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('assumedSecret', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertIsInt($creds->getExpiration());
        $this->assertFalse($creds->isExpired());
    }

    public function testMemoizedRoleProfileCachesNonRecoverableRefreshError(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $this->createDefaultRoleProfile();

        $result = [
            'Credentials' => [
                'AccessKeyId' => 'assumedKey',
                'SecretAccessKey' => 'assumedSecret',
                'SessionToken' => 'assumedToken',
                'Expiration' => DateTimeResult::fromEpoch($now + 30)
            ],
        ];
        $calls = 0;
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'retries' => 0,
            'handler' => static function () use (&$calls, $result): PromiseInterface {
                $calls++;
                if ($calls === 1) {
                    return Create::promiseFor(new Result($result));
                }

                return Create::rejectionFor(new StsException(
                    'access denied',
                    new Command('AssumeRole'),
                    ['code' => 'AccessDenied']
                ));
            },
        ]);
        $provider = CredentialProvider::memoize(
            CredentialProvider::ini('default', null, ['stsClient' => $sts])
        );

        try {
            $this->assertSame('assumedKey', $provider()->wait()->getAccessKeyId());

            $firstError = null;
            try {
                $provider()->wait();
                $this->fail('Expected a non-recoverable STS error.');
            } catch (NonRecoverableCredentialsException $e) {
                $firstError = $e;
                $this->assertInstanceOf(StsException::class, $e->getPrevious());
            }

            try {
                $provider()->wait();
                $this->fail('Expected the cached non-recoverable STS error.');
            } catch (NonRecoverableCredentialsException $e) {
                $this->assertSame($firstError, $e);
            }

            $this->assertSame(2, $calls);
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizedRoleProfileCachesInitialNonRecoverableError(): void
    {
        $_SERVER['aws_time'] = 1000000000;
        $this->createDefaultRoleProfile();
        $calls = 0;
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'retries' => 0,
            'handler' => static function () use (&$calls): PromiseInterface {
                $calls++;
                return Create::rejectionFor(new StsException(
                    'access denied',
                    new Command('AssumeRole'),
                    ['code' => 'AccessDenied']
                ));
            },
        ]);
        $provider = CredentialProvider::memoize(
            CredentialProvider::ini('default', null, ['stsClient' => $sts])
        );

        try {
            $firstError = null;
            try {
                $provider()->wait();
                $this->fail('Expected a non-recoverable STS error.');
            } catch (NonRecoverableCredentialsException $e) {
                $firstError = $e;
                $this->assertInstanceOf(StsException::class, $e->getPrevious());
            }

            try {
                $provider()->wait();
                $this->fail('Expected the cached non-recoverable STS error.');
            } catch (NonRecoverableCredentialsException $e) {
                $this->assertSame($firstError, $e);
            }

            $this->assertSame(1, $calls);
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testDefaultProviderContinuesAfterRecoverableRoleProfileError(): void
    {
        $this->createDefaultRoleProfile();
        putenv('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI=/credentials');
        $stsCalls = 0;
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'retries' => 0,
            'handler' => static function () use (&$stsCalls): PromiseInterface {
                $stsCalls++;
                return Create::rejectionFor(new StsException(
                    'service unavailable',
                    new Command('AssumeRole'),
                    ['code' => 'ServiceUnavailable']
                ));
            },
        ]);
        $ecsCalls = 0;
        $ecsClient = static function () use (&$ecsCalls): PromiseInterface {
            $ecsCalls++;
            return Create::promiseFor(new Response(
                200,
                [],
                json_encode([
                    'AccessKeyId' => 'ecsKey',
                    'SecretAccessKey' => 'ecsSecret',
                    'Token' => 'ecsToken',
                    'Expiration' => gmdate('c', time() + 3600),
                ])
            ));
        };

        try {
            $provider = CredentialProvider::defaultProvider([
                'stsClient' => $sts,
                'client' => $ecsClient,
            ]);
            $credentials = $provider()->wait();

            $this->assertSame('ecsKey', $credentials->getAccessKeyId());
            $this->assertSame(1, $stsCalls);
            $this->assertSame(1, $ecsCalls);
        } finally {
            putenv('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI=');
            unset($_SERVER['AWS_CONTAINER_CREDENTIALS_RELATIVE_URI']);
        }
    }

    public function testCreatesFromRoleArnWithSourceProfileEmitsNoticeOnFallbackRegion(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'NOTICE: STS client created without explicit `region` configuration'
        );
        set_error_handler(function ($errno, $errstr): void {
            throw new \RuntimeException($errstr, $errno);
        });

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = defaultSecret
[assume]
role_arn = arn:aws:iam::foo:role/role_name
source_profile = default
role_session_name = foobar
EOT;
        try {
            file_put_contents($awsDir . '/credentials', $ini);
            call_user_func(CredentialProvider::ini('assume', null))->wait();
        } finally {
            restore_error_handler();
        }
    }

    public function testCreatesFromRoleArnWithCredentialSourceEmitsNoticeOnFallbackRegion(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'NOTICE: STS client created without explicit `region` configuration'
        );
        set_error_handler(function ($errno, $errstr): void {
            throw new \RuntimeException($errstr, $errno);
        });
        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[assume-with-credential-source]
role_arn=arn:aws:iam::foo:role/role_name
credential_source=Environment
role_session_name=test_session
EOT;
        try {
            file_put_contents($awsDir . '/credentials', $ini);

            // Set up environment credentials for credential_source=Environment
            putenv(CredentialProvider::ENV_KEY . '=foo');
            putenv(CredentialProvider::ENV_SECRET . '=bar');


            call_user_func(CredentialProvider::ini('assume-with-credential-source', null))->wait();
        } finally {
            restore_error_handler();
        }
    }

    public function testCreatesFromRoleArnCatchesCircular(): void
    {
        $this->expectExceptionMessage("Circular source_profile reference found.");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[assume1]
role_arn = arn:aws:iam::012345678910:role/role_name1
source_profile = assume2
role_session_name = foobar1
[assume2]
role_arn = arn:aws:iam::012345678910:role/role_name2
source_profile = assume1
role_session_name = foobar2
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        call_user_func(CredentialProvider::ini('assume2', null, []))->wait();
    }

    public function testSetsRoleSessionNameToDefault(): void
    {
        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = defaultSecret
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
source_profile = default
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        $result = [
            'Credentials' => [
                'AccessKeyId' => 'foo',
                'SecretAccessKey' => 'assumedSecret',
                'SessionToken' => null,
                'Expiration' => DateTimeResult::fromEpoch(time() + 10)
            ],
        ];

        $sts = $this->getTestClient('Sts');
        $this->addMockResults($sts, [new Result($result)]);

        $history = new History();
        $sts->getHandlerList()->appendSign(\Aws\Middleware::history($history));

        $config = ['stsClient' => $sts];
        call_user_func(CredentialProvider::ini('assume', null, $config))->wait();

        $body = (string)$history->getLastRequest()->getBody();
        $this->assertMatchesRegularExpression('/RoleSessionName=aws-sdk-php-\d{13}/', $body);
    }

    public function testEnsuresAssumeRoleCanBeDisabled(): void
    {
        $this->expectExceptionMessage("Role assumption profiles are disabled. Failed to load profile assume");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = baz
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
source_profile = default
EOT;
        file_put_contents($awsDir . '/credentials', $ini);
        putenv('AWS_PROFILE=assume');

        $config = [
            'preferStaticCredentials' => false,
            'disableAssumeRole' => true
        ];
        call_user_func(CredentialProvider::ini("assume", null, $config))->wait();
    }

    public function testEnsuresSourceProfileIsSpecified(): void
    {
        $this->expectExceptionMessage("Either source_profile or credential_source must be set using profile assume, but not both");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = baz
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
EOT;
        file_put_contents($awsDir . '/credentials', $ini);
        putenv('AWS_PROFILE=assume');

        call_user_func(CredentialProvider::ini())->wait();
    }

    public function testAssumeRoleInConfigFromCredentialSourceNoRoleArn(): void
    {
        $this->expectExceptionMessage("A role_arn must be provided with credential_source in");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        putenv(CredentialProvider::ENV_KEY . '=abc');
        putenv(CredentialProvider::ENV_SESSION . '');

        $credentials = <<<EOT
[assume]
credential_source = Environment
role_arn = 
EOT;
        file_put_contents($awsDir . '/credentials', $credentials);

        call_user_func(CredentialProvider::ini('assume', $awsDir . '/credentials', []))->wait();
    }

    public function testAssumeRoleInConfigFromFailingCredentialsSource(): void
    {
        $this->expectExceptionMessage("Could not find environment variable credentials in AWS_ACCESS_KEY_ID/AWS_SECRET_ACCESS_KEY");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        putenv(CredentialProvider::ENV_KEY . '=abc');
        putenv(CredentialProvider::ENV_SESSION . '');

        $credentials = <<<EOT
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
credential_source = Environment
EOT;
        file_put_contents($awsDir . '/credentials', $credentials);

        $result = CredentialProvider::getCredentialsFromSource('assume', $awsDir . '/credentials', []);
        self::assertInstanceOf('GuzzleHttp\Promise\RejectedPromise', $result);
        $result->wait();
    }

    public function testAssumeRoleInConfigFromCredentialsSourceEnvironment(): void
    {
        $awsDir = $this->createAwsHome();
        putenv(CredentialProvider::ENV_KEY . '=abc');
        putenv(CredentialProvider::ENV_SECRET . '=123');
        putenv(CredentialProvider::ENV_SESSION . '');

        $credentials = <<<EOT
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
credential_source = Environment
EOT;
        file_put_contents($awsDir . '/credentials', $credentials);

        $creds = call_user_func(CredentialProvider::getCredentialsFromSource('assume', $awsDir . '/credentials', []))->wait();
        $this->assertSame('abc', $creds->getAccessKeyId());
        $this->assertSame('123', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
    }

    public function testAssumeRoleInConfigFromCredentialsSourceEc2InstanceMetadata(): void
    {
        $this->expectExceptionMessage("Error retrieving credentials from the instance profile metadata service");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $credentials = <<<EOT
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
credential_source = Ec2InstanceMetadata
EOT;
        file_put_contents($awsDir . '/credentials', $credentials);

        $result = CredentialProvider::getCredentialsFromSource('assume', $awsDir . '/credentials', []);
        self::assertInstanceOf('GuzzleHttp\Promise\RejectedPromise', $result);
        $result->wait();
    }

    public function testAssumeRoleInConfigFromCredentialsSourceEcsContainer(): void
    {
        $this->expectExceptionMessage("Error retrieving credentials from container metadata");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $credentials = <<<EOT
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
credential_source = EcsContainer
EOT;
        file_put_contents($awsDir . '/credentials', $credentials);

        $result = CredentialProvider::getCredentialsFromSource('assume', $awsDir . '/credentials', []);
        self::assertInstanceOf('GuzzleHttp\Promise\RejectedPromise', $result);
        $result->wait();
    }

    public function testAssumeRoleInConfigFromInvalidCredentialsSource(): void
    {
        $this->expectExceptionMessage("Invalid credential_source found in config file: InvalidSource. Valid inputs include Environment, Ec2InstanceMetadata, and EcsContainer.");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $credentials = <<<EOT
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
credential_source = InvalidSource
EOT;
        file_put_contents($awsDir . '/credentials', $credentials);

        $result = CredentialProvider::getCredentialsFromSource('assume', $awsDir . '/credentials', []);
        self::assertInstanceOf('GuzzleHttp\Promise\RejectedPromise', $result);
        $result->wait();
    }

    public function testAssumeRoleInConfigFromCredentialsSourceAndSourceProfile(): void
    {
        $this->expectExceptionMessage("Either source_profile or credential_source must be set using profile assume, but not both");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
credential_source = Environment
source_profile = default
EOT;
        file_put_contents($awsDir . '/credentials', $ini);
        putenv('AWS_PROFILE=assume');

        call_user_func(CredentialProvider::ini())->wait();
    }

    public function testEnsuresSourceProfileConfigIsSpecified(): void
    {
        $this->expectExceptionMessage("source_profile default using profile assume does not exist");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
source_profile = default
EOT;
        file_put_contents($awsDir . '/credentials', $ini);
        putenv('AWS_PROFILE=assume');

        call_user_func(CredentialProvider::ini())->wait();
    }

    public function testEnsuresSourceProfileHasCredentials(): void
    {
        $this->expectExceptionMessage("No credentials present in INI profile 'default'");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
source_profile = default
EOT;
        file_put_contents($awsDir . '/credentials', $ini);
        putenv('AWS_PROFILE=assume');

        call_user_func(CredentialProvider::ini())->wait();
    }

    public function testLegacySsoProfileProvider(): void
    {
        $awsDir = $this->createAwsHome();
        $expiration = DateTimeResult::fromEpoch(time() + 1000);
        $ini = <<<EOT
[default]
sso_start_url = url.co.uk
sso_region = us-west-2
sso_account_id = 12345
sso_role_name = roleName
EOT;
        $tokenFile = <<<EOT
{"startUrl" : "url.com", "accessToken" : "token", "expiresAt": "$expiration" }
EOT;

        $configFilename = $awsDir . '/config';
        file_put_contents($configFilename, $ini);

        $tokenFileDirectory = $awsDir . "/sso/cache/";
        if (!is_dir($tokenFileDirectory)) {
            mkdir($tokenFileDirectory, 0777, true);
        }
        $tokenFileName = $tokenFileDirectory . sha1("url.co.uk") . '.json';
        file_put_contents($tokenFileName, $tokenFile);

        $result = [
            'roleCredentials' => [
                'accessKeyId' => 'foo',
                'secretAccessKey' => 'assumedSecret',
                'sessionToken' => null,
                'expiration' => $expiration
            ],
        ];

        $sso = $this->getTestClient('Sso', ['credentials' => false]);
        $this->addMockResults($sso, [new Result($result)]);

        $creds = call_user_func(CredentialProvider::sso('default', $configFilename, ['ssoClient' => $sso]))->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('assumedSecret', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertGreaterThan(DateTimeResult::fromEpoch(time())->getTimestamp(), $creds->getExpiration());
    }

    public function testSsoProfileProviderWithNewFileFormat(): void
    {
        $awsDir = $this->createAwsHome();
        $expiration = time() + 1000;
        $expirationMilliseconds = $expiration * 1000;
        $ini = <<<EOT
[default]
sso_account_id = 12345
sso_session = session-name
sso_role_name = roleName

[sso-session session-name]
sso_start_url = url.co.uk
sso_region = us-west-2
EOT;
        $tokenFile = <<<EOT
{
    "startUrl": "https://d-123.awsapps.com/start",
    "region": "us-west-2",
    "accessToken": "token",
    "expiresAt": "2500-12-25T21:30:00Z"
}
EOT;

        file_put_contents($awsDir . '/config', $ini);

        $tokenFileDirectory = $awsDir . "/sso/cache/";
        if (!is_dir($tokenFileDirectory)) {
            mkdir($tokenFileDirectory, 0777, true);
        }
        $tokenLocation = SsoTokenProvider::getTokenLocation('session-name');
        if (!is_dir(dirname($tokenLocation))) {
            mkdir(dirname($tokenLocation), 0777, true);
        }
        file_put_contents($tokenLocation, $tokenFile);

        $result = [
            'roleCredentials' => [
                'accessKeyId' => 'foo',
                'secretAccessKey' => 'assumedSecret',
                'sessionToken' => null,
                'expiration' => $expirationMilliseconds
            ],
        ];

        $sso = $this->getTestClient('Sso', ['credentials' => false]);
        $this->addMockResults($sso, [new Result($result)]);

        $creds = call_user_func(CredentialProvider::sso('default', $awsDir . '/config', ['ssoClient' => $sso]))->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('assumedSecret', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertGreaterThan(DateTimeResult::fromEpoch(time())->getTimestamp(), $creds->getExpiration());
        $this->assertEquals($creds->getExpiration(), $expiration);
    }

    public static function ssoMissingExpirationProvider(): array
    {
        return [
            'missing' => [[]],
            'zero' => [['expiration' => 0]],
        ];
    }

    /**
     * SSO GetRoleCredentials marks expiration as optional. A missing or 0
     * value gives credentials without an expiration, with no PHP warning.
     */
    #[DataProvider('ssoMissingExpirationProvider')]
    public function testSsoProfileProviderTreatsMissingOrZeroExpirationAsNone(
        array $expirationField
    ): void {
        $awsDir = $this->createAwsHome();
        file_put_contents($awsDir . '/config', <<<EOT
[default]
sso_account_id = 12345
sso_session = session-name
sso_role_name = roleName

[sso-session session-name]
sso_start_url = url.co.uk
sso_region = us-west-2
EOT);
        $tokenLocation = SsoTokenProvider::getTokenLocation('session-name');
        if (!is_dir(dirname($tokenLocation))) {
            mkdir(dirname($tokenLocation), 0777, true);
        }
        file_put_contents($tokenLocation, json_encode([
            'startUrl' => 'https://d-123.awsapps.com/start',
            'region' => 'us-west-2',
            'accessToken' => 'token',
            'expiresAt' => '2500-12-25T21:30:00Z',
        ]));

        $sso = $this->getTestClient('Sso', ['credentials' => false]);
        $this->addMockResults($sso, [new Result([
            'roleCredentials' => [
                'accessKeyId' => 'foo',
                'secretAccessKey' => 'assumedSecret',
                'sessionToken' => null,
            ] + $expirationField,
        ])]);

        $warnings = [];
        set_error_handler(function ($errno, $errstr) use (&$warnings): bool {
            $warnings[] = $errstr;
            return true;
        });
        try {
            $creds = call_user_func(
                CredentialProvider::sso('default', $awsDir . '/config', ['ssoClient' => $sso])
            )->wait();
        } finally {
            restore_error_handler();
        }

        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertNull($creds->getExpiration());
        $this->assertSame([], $warnings);
    }

    /**
     * An expired SSO token with no refresh token rejects with a
     * non-recoverable error that chains SsoTokenExpiredException, so
     * memoize() can keep valid cached role credentials.
     */
    public function testSsoProfileProviderReportsExpiredTokenThatCannotBeRefreshed(): void
    {
        $awsDir = $this->createAwsHome();
        file_put_contents($awsDir . '/config', <<<EOT
[default]
sso_account_id = 12345
sso_session = session-name
sso_role_name = roleName

[sso-session session-name]
sso_start_url = url.co.uk
sso_region = us-west-2
EOT);
        $tokenLocation = SsoTokenProvider::getTokenLocation('session-name');
        if (!is_dir(dirname($tokenLocation))) {
            mkdir(dirname($tokenLocation), 0777, true);
        }
        file_put_contents($tokenLocation, json_encode([
            'startUrl' => 'https://d-123.awsapps.com/start',
            'region' => 'us-west-2',
            'accessToken' => 'token',
            'expiresAt' => gmdate('Y-m-d\TH:i:s\Z', time() - 60),
        ]));
        touch($tokenLocation, time() - 31);

        $sso = $this->getTestClient('Sso', ['credentials' => false]);
        try {
            call_user_func(
                CredentialProvider::sso('default', $awsDir . '/config', ['ssoClient' => $sso])
            )->wait();
            $this->fail('Expected a NonRecoverableCredentialsException.');
        } catch (NonRecoverableCredentialsException $e) {
            $this->assertStringContainsString('has expired and could not be refreshed', $e->getMessage());
            $this->assertInstanceOf(\Aws\Exception\SsoTokenExpiredException::class, $e->getPrevious());
        }
    }

    public function testSsoProfileProviderReportsTokenFileThatIsNotJson(): void
    {
        $awsDir = $this->createAwsHome();
        file_put_contents($awsDir . '/config', <<<EOT
[default]
sso_account_id = 12345
sso_session = session-name
sso_role_name = roleName

[sso-session session-name]
sso_start_url = url.co.uk
sso_region = us-west-2
EOT);
        $tokenLocation = SsoTokenProvider::getTokenLocation('session-name');
        if (!is_dir(dirname($tokenLocation))) {
            mkdir(dirname($tokenLocation), 0777, true);
        }
        file_put_contents(
            $tokenLocation,
            '{"accessToken": "sso-access-token", "expiresAt": '
        );

        $sso = $this->getTestClient('Sso', ['credentials' => false]);
        try {
            call_user_func(
                CredentialProvider::sso('default', $awsDir . '/config', ['ssoClient' => $sso])
            )->wait();
            $this->fail('Expected a NonRecoverableCredentialsException.');
        } catch (NonRecoverableCredentialsException $e) {
            $this->assertInstanceOf(\Aws\Exception\TokenException::class, $e->getPrevious());
            $this->assertStringContainsString(
                'does not contain valid JSON',
                $e->getPrevious()->getMessage()
            );
        }
    }

    public function testSsoProfileProviderAddedToDefaultChain(): void
    {
        $awsDir = $this->createAwsHome();
        $expiration = DateTimeResult::fromEpoch(time() + 1000);
        $ini = <<<EOT
[profile default]
sso_start_url = url.co.uk
sso_region = us-west-2
sso_account_id = 12345
sso_role_name = roleName
EOT;
        $tokenFile = <<<EOT
{"startUrl" : "url.com", "accessToken" : "token", "expiresAt": "$expiration" }
EOT;

        file_put_contents($awsDir . '/config', $ini);

        $tokenFileDirectory = $awsDir . "/sso/cache/";
        if (!is_dir($tokenFileDirectory)) {
            mkdir($tokenFileDirectory, 0777, true);
        }
        $tokenFileName = $tokenFileDirectory . sha1("url.co.uk") . '.json';
        file_put_contents($tokenFileName, $tokenFile);

        $sso = $this->getTestClient('Sso', ['credentials' => false]);
        $this->addMockResults($sso, [new Result(['roleCredentials' => [
            'accessKeyId' => 'foo',
            'secretAccessKey' => 'assumedSecret',
            'sessionToken' => null,
            'expiration' => $expiration
        ]])]);

        $creds = call_user_func(CredentialProvider::defaultProvider(['ssoClient' => $sso]))->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('assumedSecret', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertGreaterThan(DateTimeResult::fromEpoch(time())->getTimestamp(), $creds->getExpiration());
    }

    public function testSsoProfileProviderMissingTokenData(): void
    {
        $this->expectExceptionMessage("must contain an access token and an expiration");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
sso_start_url = url.co.uk
sso_region = us-west-2
sso_account_id = 12345
sso_role_name = roleName
EOT;
        $tokenFile = <<<EOT
{"startUrl" : "url.com", "accessToken" : "token"}
EOT;

        file_put_contents($awsDir . '/config', $ini);

        $tokenFileDirectory = $awsDir . "/sso/cache/";
        if (!is_dir($tokenFileDirectory)) {
            mkdir($tokenFileDirectory, 0777, true);
        }
        $tokenFileName = $tokenFileDirectory . sha1("url.co.uk") . '.json';
        file_put_contents($tokenFileName, $tokenFile);

        call_user_func(CredentialProvider::sso('default', $awsDir . '/config'))->wait();
    }

    public function testSsoProfileProviderMissingProfile(): void
    {
        $this->expectExceptionMessage("Profile nonExistingProfile does not exist in");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
sso_start_url = url.co.uk
sso_region = us-west-2
sso_account_id = 12345
sso_role_name = roleName
EOT;
        $tokenFile = <<<EOT
{"startUrl" : "url.com", "accessToken" : "token"}
EOT;

        file_put_contents($awsDir . '/config', $ini);

        $tokenFileDirectory = $awsDir . "/sso/cache/";
        if (!is_dir($tokenFileDirectory)) {
            mkdir($tokenFileDirectory, 0777, true);
        }
        $tokenFileName = $tokenFileDirectory . sha1("url.co.uk") . '.json';
        file_put_contents($tokenFileName, $tokenFile);

        call_user_func(CredentialProvider::sso('nonExistingProfile', $awsDir . '/config'))->wait();
    }

    public function testSsoProfileProviderBadFile(): void
    {
        $this->expectExceptionMessage("Cannot read credentials from");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $filename = $awsDir . '/config'; // intentionally not created

        call_user_func(CredentialProvider::sso('default', $filename))->wait();
    }

    public function testSsoProfileProviderFailsWithBadSsoSessionName(): void
    {
        $this->expectExceptionMessage("Could not find sso-session fakeSessionName in");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
sso_session = fakeSessionName
EOT;
        $filename = $awsDir . '/config';
        file_put_contents($filename, $ini);

        call_user_func(CredentialProvider::sso('default', $filename))->wait();
    }

    public function testSsoProfileProviderMissingData(): void
    {
        $this->expectExceptionMessage("must contain the following keys: sso_start_url, sso_region, sso_account_id, and sso_role_name");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
sso_start_url = https://url.co.uk
EOT;
        $filename = $awsDir . '/config';
        file_put_contents($filename, $ini);

        call_user_func(CredentialProvider::sso('default', $filename))->wait();
    }

    public function testPreferRoleArnToStaticCredentialsInBaseProfile(): void
    {
        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = baz
[assume]
aws_access_key_id = foo
aws_secret_access_key = staticSecret
role_arn = arn:aws:iam::012345678910:role/role_name
source_profile = default
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        $result = [
            'Credentials' => [
                'AccessKeyId' => 'foo',
                'SecretAccessKey' => 'assumedSecret',
                'SessionToken' => null,
                'Expiration' => DateTimeResult::fromEpoch(time() + 10)
            ],
        ];

        $sts = $this->getTestClient('Sts');
        $this->addMockResults($sts, [new Result($result)]);

        $config = ['stsClient' => $sts];
        $creds = call_user_func(CredentialProvider::ini('assume', null, $config))->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('assumedSecret', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertIsInt($creds->getExpiration());
        $this->assertFalse($creds->isExpired());
    }

    public function testAssumeRoleInCredentialsFromSourceInConfig(): void
    {
        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = credentialSecret
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
source_profile = configProfile
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        $config = <<<EOT
[configProfile]
aws_access_key_id = foo
aws_secret_access_key = configSecret
EOT;
        file_put_contents($awsDir . '/config', $config);
        putenv('AWS_SDK_LOAD_NONDEFAULT_CONFIG=1');

        $result = [
            'Credentials' => [
                'AccessKeyId' => 'foo',
                'SecretAccessKey' => 'assumedSecret',
                'SessionToken' => null,
                'Expiration' => DateTimeResult::fromEpoch(time() + 10)
            ],
        ];
        $sts = $this->getTestClient('Sts');
        $this->addMockResults($sts, [new Result($result)]);

        $creds = call_user_func(CredentialProvider::ini('assume', null, ['stsClient' => $sts]))->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('assumedSecret', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertIsInt($creds->getExpiration());
        $this->assertFalse($creds->isExpired());
    }

    #[DataProvider('sourceProfileProvider')]
    public function testResolvesSourceProfileCredentialsByType(
        string $source,
        string $expectedMessage
    ): void {
        $awsDir = $this->createAwsHome();
        file_put_contents($awsDir . '/config', <<<EOT
[profile assume]
role_arn = arn:aws:iam::012345678910:role/role_name
source_profile = src
region = us-east-1
[profile src]
$source
EOT
        );

        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage($expectedMessage);
        CredentialProvider::ini('profile assume', $awsDir . '/config')()->wait();
    }

    public static function sourceProfileProvider(): array
    {
        return [
            'credential_process' => [
                'credential_process = echo {}',
                'credential_process does not return valid credentials',
            ],
            'sso_session' => [
                'sso_session = missing',
                'Could not find sso-session missing',
            ],
            'login_session' => [
                'login_session = arn:aws:iam::012345678910:user/test',
                "Failed to load cached credentials for profile 'src'",
            ],
        ];
    }

    public function testResolvesProcessSourceProfileFromConfigWithCredentialsFile(): void
    {
        $awsDir = $this->createAwsHome();
        file_put_contents($awsDir . '/credentials', <<<EOT
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
source_profile = src
region = us-east-1
EOT
        );
        file_put_contents($awsDir . '/config', <<<EOT
[profile src]
credential_process = echo {}
EOT
        );
        putenv('AWS_SDK_LOAD_NONDEFAULT_CONFIG=1');

        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('credential_process does not return valid credentials');
        CredentialProvider::ini('assume')()->wait();
    }

    public function testAssumeRoleInConfigFromSourceInCredentials(): void
    {
        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[default]
aws_access_key_id = foo
aws_secret_access_key = credentialSecret
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        $config = <<<EOT
[assume]
role_arn = arn:aws:iam::012345678910:role/role_name
source_profile = default
EOT;
        file_put_contents($awsDir . '/config', $config);
        putenv('AWS_SDK_LOAD_NONDEFAULT_CONFIG=1');

        $result = [
            'Credentials' => [
                'AccessKeyId' => 'foo',
                'SecretAccessKey' => 'assumedSecret',
                'SessionToken' => null,
                'Expiration' => DateTimeResult::fromEpoch(time() + 10)
            ],
        ];
        $sts = $this->getTestClient('Sts');
        $this->addMockResults($sts, [new Result($result)]);

        $creds = call_user_func(CredentialProvider::ini('assume', null, ['stsClient' => $sts]))->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('assumedSecret', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertIsInt($creds->getExpiration());
        $this->assertFalse($creds->isExpired());
    }

    public function testPrefersEnvToProfileInAssumeRoleWebIdentity(): void
    {
        $awsDir = $this->createAwsHome();
        $tokenPath = $awsDir . '/token';
        file_put_contents($tokenPath, 'token');

        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $tokenPath);
        putenv('AWS_ROLE_ARN=arn:aws:iam::012345678910:role/role_name');
        putenv('AWS_ROLE_SESSION_NAME=fooEnv');

        $ini = <<<EOT
[default]
web_identity_token_file = /invalid/path
role_arn = arn:aws:iam::012345678910:role/role_name
role_session_name = barSession
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        $result = [
            'Credentials' => [
                'AccessKeyId' => 'foo',
                'SecretAccessKey' => 'assumedSecret',
                'SessionToken' => null,
                'Expiration' => DateTimeResult::fromEpoch(time() + 10)
            ],
        ];
        $sts = $this->getTestClient('Sts', ['credentials' => false]);
        $sts->getHandlerList()->setHandler(function ($c, $r) use ($result): PromiseInterface {
            $this->assertSame('fooEnv', $c->toArray()['RoleSessionName']);
            return Create::promiseFor(new Result($result));
        });

        $creds = call_user_func(
            CredentialProvider::assumeRoleWithWebIdentityCredentialProvider(['stsClient' => $sts])
        )->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('assumedSecret', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertIsInt($creds->getExpiration());
        $this->assertFalse($creds->isExpired());
    }

    public function testAssumeRoleWebIdentityFromCredentials(): void
    {
        $awsDir = $this->createAwsHome();
        $tokenPath = $awsDir . '/token';
        file_put_contents($tokenPath, 'token');
        putenv('AWS_PROFILE=credentials');

        $ini = <<<EOT
[credentials]
web_identity_token_file = $tokenPath
role_arn = arn:aws:iam::012345678910:role/role_name
role_session_name = fooCreds
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        $result = [
            'Credentials' => [
                'AccessKeyId' => 'foo',
                'SecretAccessKey' => 'assumedSecret',
                'SessionToken' => null,
                'Expiration' => DateTimeResult::fromEpoch(time() + 10)
            ],
        ];
        $sts = $this->getTestClient('Sts', ['credentials' => false]);
        $sts->getHandlerList()->setHandler(function ($c, $r) use ($result): PromiseInterface {
            $this->assertSame('fooCreds', $c->toArray()['RoleSessionName']);
            return Create::promiseFor(new Result($result));
        });

        $creds = call_user_func(
            CredentialProvider::assumeRoleWithWebIdentityCredentialProvider(['stsClient' => $sts])
        )->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('assumedSecret', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertIsInt($creds->getExpiration());
        $this->assertFalse($creds->isExpired());
    }

    public function testAssumeRoleWebIdentityFromConfig(): void
    {
        $awsDir = $this->createAwsHome();
        $tokenPath = $awsDir . '/token';
        file_put_contents($tokenPath, 'token');
        putenv('AWS_PROFILE=config');

        $ini = <<<EOT
[profile config]
web_identity_token_file = $tokenPath
role_arn = arn:aws:iam::012345678910:role/role_name
role_session_name = fooConfig
EOT;
        file_put_contents($awsDir . '/config', $ini);

        $result = [
            'Credentials' => [
                'AccessKeyId' => 'foo',
                'SecretAccessKey' => 'assumedSecret',
                'SessionToken' => null,
                'Expiration' => DateTimeResult::fromEpoch(time() + 10)
            ],
        ];
        $sts = $this->getTestClient('Sts', ['credentials' => false]);
        $sts->getHandlerList()->setHandler(function ($c, $r) use ($result): PromiseInterface {
            $this->assertSame('fooConfig', $c->toArray()['RoleSessionName']);
            return Create::promiseFor(new Result($result));
        });

        $creds = call_user_func(CredentialProvider::assumeRoleWithWebIdentityCredentialProvider(
            ['stsClient' => $sts])
        )->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('assumedSecret', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertIsInt($creds->getExpiration());
        $this->assertFalse($creds->isExpired());
    }

    #[DataProvider('webIdentityRegionProvider')]
    public function testAssumeRoleWebIdentityReusesDefaultStsClientAcrossRefreshes(
        array $config,
        string $cacheKey,
        int $expectedNotices
    ): void
    {
        $awsDir = $this->createAwsHome();
        $tokenPath = $awsDir . '/token';
        file_put_contents($tokenPath, 'token');
        putenv('AWS_WEB_IDENTITY_TOKEN_FILE=' . $tokenPath);
        putenv('AWS_ROLE_ARN=arn:aws:iam::012345678910:role/role_name');
        // Make the first STS call fail fast and offline.
        putenv('AWS_ENDPOINT_URL_STS=http://127.0.0.1:1');
        putenv('AWS_MAX_ATTEMPTS=1');

        $notices = 0;
        set_error_handler(function () use (&$notices): bool {
            $notices++;
            return true;
        }, E_USER_NOTICE);
        try {
            $provider = CredentialProvider::assumeRoleWithWebIdentityCredentialProvider($config);
            $provider();
            $sts = (new \ReflectionFunction($provider))
                ->getClosureUsedVariables()['defaultStsClients'][$cacheKey];
            $this->addMockResults($sts, [[
                'Credentials' => [
                    'AccessKeyId' => 'foo',
                    'SecretAccessKey' => 'assumedSecret',
                    'SessionToken' => null,
                    'Expiration' => DateTimeResult::fromEpoch(time() + 10)
                ],
            ]]);

            $creds = $provider()->wait();
        } finally {
            restore_error_handler();
        }

        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame(
            $sts,
            (new \ReflectionFunction($provider))
                ->getClosureUsedVariables()['defaultStsClients'][$cacheKey]
        );
        $this->assertSame($expectedNotices, $notices);
    }

    public static function webIdentityRegionProvider(): array
    {
        return [
            'configured region' => [['region' => 'us-west-2'], 'us-west-2', 0],
            'fallback region' => [[], CredentialProvider::FALLBACK_REGION, 1],
        ];
    }

    public function testAssumeRoleWebIdentityFromFilename(): void
    {
        $awsDir = $this->createAwsHome();
        $tokenPath = $awsDir . '/token';
        file_put_contents($tokenPath, 'token');
        putenv('AWS_PROFILE=fooProfile');

        $ini = <<<EOT
[fooProfile]
web_identity_token_file = $tokenPath
role_arn = arn:aws:iam::012345678910:role/role_name
role_session_name = fooRole
EOT;
        file_put_contents($awsDir . '/fooCreds', $ini);

        $result = [
            'Credentials' => [
                'AccessKeyId' => 'foo',
                'SecretAccessKey' => 'assumedSecret',
                'SessionToken' => null,
                'Expiration' => DateTimeResult::fromEpoch(time() + 10)
            ],
        ];
        $sts = $this->getTestClient('Sts', ['credentials' => false]);
        $sts->getHandlerList()->setHandler(function ($c, $r) use ($result): PromiseInterface {
            $this->assertSame('fooRole', $c->toArray()['RoleSessionName']);
            return Create::promiseFor(new Result($result));
        });

        $config = [
            'stsClient' => $sts,
            'filename' => $awsDir . '/fooCreds'
        ];
        $creds = call_user_func(
            CredentialProvider::assumeRoleWithWebIdentityCredentialProvider($config)
        )->wait();
        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('assumedSecret', $creds->getSecretKey());
        $this->assertNull($creds->getSecurityToken());
        $this->assertIsInt($creds->getExpiration());
        $this->assertFalse($creds->isExpired());
    }

    public function testEnsuresAssumeRoleWebIdentityProfileIsPresent(): void
    {
        $this->expectExceptionMessage("Unknown profile: fooProfile");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        putenv('AWS_PROFILE=fooProfile');

        $ini = <<<EOT
[barProfile]
web_identity_token_file = /token/path
role_arn = arn:aws:iam::012345678910:role/role_name
EOT;
        file_put_contents($awsDir . '/credentials', $ini);

        call_user_func(
            CredentialProvider::assumeRoleWithWebIdentityCredentialProvider()
        )->wait();
    }

    public function testEnsuresAssumeRoleWebIdentityProfileInDefaultFiles(): void
    {
        $this->expectExceptionMessage("Unknown profile: fooProfile");
        $this->expectException(\Aws\Exception\CredentialsException::class);

        $awsDir = $this->createAwsHome();
        putenv('AWS_PROFILE=fooProfile');
        touch($awsDir . '/credentials');
        touch($awsDir . '/config');

        call_user_func(
            CredentialProvider::assumeRoleWithWebIdentityCredentialProvider()
        )->wait();
    }

    public function testGetsHomeDirectoryForWindowsUsers(): void
    {
        putenv('HOME=');
        putenv('HOMEDRIVE=C:');
        putenv('HOMEPATH=\\Michael\\Home');
        $ref = new \ReflectionClass(CredentialProvider::class);
        $meth = $ref->getMethod('getHomeDir');
        $this->assertSame('C:\\Michael\\Home', $meth->invoke(null));
    }

    public function testMemoizes(): void
    {
        $called = 0;
        $creds = new Credentials('foo', 'bar');
        $f = static function () use (&$called, $creds): PromiseInterface {
            $called++;
            return Create::promiseFor($creds);
        };
        $p = CredentialProvider::memoize($f);
        $this->assertSame($creds, $p()->wait());
        $this->assertSame(1, $called);
        $this->assertSame($creds, $p()->wait());
        $this->assertSame(1, $called);
    }

    public function testMemoizesCleansUpOnError(): void
    {
        $called = 0;
        $f = static function () use (&$called): PromiseInterface {
            $called++;
            return Create::rejectionFor('Error');
        };
        $p = CredentialProvider::memoize($f);
        $p()->wait(false);
        $p()->wait(false);
        $this->assertSame(2, $called);
    }

    public function testMemoizeRefreshesWhenExpiringWithinThreshold(): void
    {
        // Per the SEP, the initial fetch returns whatever the source gives and
        // does not immediately re-refresh. creds1 has a 30s lifetime (advisory
        // window 300s), so the NEXT call, still within the advisory window,
        // refreshes to creds2.
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $called = 0;
        $creds1 = new Credentials('foo', 'bar', null, $now + 30, null, CredentialSources::STS_ASSUME_ROLE);
        $creds2 = new Credentials('baz', 'qux', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE);

        $f = static function () use (&$called, $creds1, $creds2): Promise\PromiseInterface {
            $called++;
            return Create::promiseFor($called === 1 ? $creds1 : $creds2);
        };

        $p = CredentialProvider::memoize($f);

        $result = $p()->wait();
        $this->assertSame($creds1, $result);
        $this->assertSame(1, $called);

        $result = $p()->wait();
        $this->assertSame($creds2, $result);
        $this->assertSame(2, $called);

        unset($_SERVER['aws_time']);
    }

    public function testMemoizeDoesNotRefreshWhenValid(): void
    {
        // Credentials with a long lifetime are outside every refresh window, so
        // no refresh is attempted on subsequent calls.
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $called = 0;
        $creds = new Credentials('foo', 'bar', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE);

        $f = static function () use (&$called, $creds): Promise\PromiseInterface {
            $called++;
            return Create::promiseFor($creds);
        };

        $p = CredentialProvider::memoize($f);

        $result = $p()->wait();
        $this->assertSame($creds, $result);
        $this->assertSame(1, $called);

        $result = $p()->wait();
        $this->assertSame($creds, $result);
        $this->assertSame(1, $called);

        unset($_SERVER['aws_time']);
    }

    public function testMemoizeCachesExpiredCredentialsOnInitialFetch(): void
    {
        // A source response whose Expiration is at or before now is treated as
        // a failed refresh when credentials are already cached. On the initial
        // fetch there is nothing to fall back on, so the SDK caches and returns
        // the expired credentials rather than raising. Because they are
        // expired, the next call attempts a mandatory refresh.
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $expired = new Credentials('foo', 'bar', null, $now - 10, null, CredentialSources::STS_ASSUME_ROLE);
        $fresh = new Credentials('baz', 'qux', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE);

        $calls = 0;
        $f = static function () use (&$calls, $expired, $fresh): Promise\PromiseInterface {
            $calls++;
            return Create::promiseFor($calls === 1 ? $expired : $fresh);
        };

        $p = CredentialProvider::memoize($f);

        try {
            $this->assertSame(
                $expired,
                $p()->wait(),
                'the initial fetch caches and returns the expired credentials'
            );
            $this->assertSame(1, $calls);

            // Expired cached credentials route the next call through a mandatory
            // refresh, which succeeds.
            $this->assertSame($fresh, $p()->wait(), 'the next call refreshes the expired credentials');
            $this->assertSame(2, $calls);
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizeRefreshesOnSecondCallAtExactThreshold(): void
    {
        // creds1 expires in exactly 60s. The initial fetch returns creds1. The
        // next call, within the advisory window, refreshes to creds2.
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $called = 0;
        $creds1 = new Credentials('foo', 'bar', null, $now + 60, null, CredentialSources::STS_ASSUME_ROLE);
        $creds2 = new Credentials('baz', 'qux', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE);

        $f = static function () use (&$called, $creds1, $creds2): Promise\PromiseInterface {
            $called++;
            return Create::promiseFor($called === 1 ? $creds1 : $creds2);
        };

        $p = CredentialProvider::memoize($f);

        $result = $p()->wait();
        $this->assertSame($creds1, $result);
        $this->assertSame(1, $called);

        $result = $p()->wait();
        $this->assertSame($creds2, $result);
        $this->assertSame(2, $called);

        unset($_SERVER['aws_time']);
    }

    /**
     * SEP Concurrency Test 1: advisory window, concurrent callers.
     *
     * While credentials are within the advisory window, one caller starts the
     * refresh. A second caller arriving while that refresh is still in flight
     * returns immediately with the existing cached credentials and does NOT
     * start a second refresh. The source is contacted exactly once.
     */
    public function testMemoizeAdvisoryConcurrentCallersDoNotStartSecondRefresh(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;

        // Initial creds: 6h lifetime -> 3600s advisory window, 60s mandatory.
        $initial = new Credentials('AKID1', 'secret1', null, $now + 21600, null, CredentialSources::STS_ASSUME_ROLE);
        $fresh   = new Credentials('AKID2', 'secret2', null, $now + 21600, null, CredentialSources::STS_ASSUME_ROLE);

        $calls = 0;
        $pending = null;        // the in-flight refresh promise the test controls
        $f = static function () use (&$calls, &$pending, $initial, $fresh) {
            $calls++;
            if ($calls === 1) {
                // Initial fetch resolves immediately.
                return Create::promiseFor($initial);
            }
            // Refresh: return a promise that stays PENDING until the test
            // resolves it, so a second caller can arrive mid-flight.
            $pending = new Promise\Promise();
            return $pending->then(static function () use ($fresh) {
                return $fresh;
            });
        };

        $p = CredentialProvider::memoize($f);

        // State 1 -> initial fetch.
        $this->assertSame($initial, $p()->wait());
        $this->assertSame(1, $calls);

        // Move into the advisory window (800s left: inside 3600 advisory,
        // outside 60 mandatory).
        $_SERVER['aws_time'] = $now + 21600 - 800;

        // Caller A starts the refresh. It does NOT resolve yet (pending source).
        $promiseA = $p();
        $this->assertSame(2, $calls, 'caller A started exactly one refresh');

        // Caller B arrives while A's refresh is in flight. Advisory rule: B
        // returns cached immediately without starting a second refresh.
        $promiseB = $p();
        $this->assertSame(2, $calls, 'caller B must NOT start a second refresh');
        $this->assertSame(
            $initial,
            $promiseB->wait(),
            'advisory concurrent caller receives existing cached credentials'
        );

        // Now let A's refresh complete. A receives the freshly refreshed creds.
        $pending->resolve(null);
        $this->assertSame(
            $fresh,
            $promiseA->wait(),
            'the caller that started the advisory refresh receives fresh credentials'
        );
        $this->assertSame(2, $calls, 'source contacted exactly once for the refresh');

        unset($_SERVER['aws_time']);
    }

    /**
     * SEP Concurrency Test 2: mandatory/expired window, concurrent callers.
     *
     * While credentials are within the mandatory window (or expired), one
     * caller starts the refresh and all other callers wait for that single
     * in-flight refresh and receive the same freshly refreshed result. The
     * source is contacted exactly once.
     */
    public function testMemoizeMandatoryConcurrentCallersJoinSingleRefresh(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;

        $initial = new Credentials('AKID1', 'secret1', null, $now + 21600, null, CredentialSources::STS_ASSUME_ROLE);
        $fresh   = new Credentials('AKID2', 'secret2', null, $now + 21600, null, CredentialSources::STS_ASSUME_ROLE);

        $calls = 0;
        $pending = null;
        $f = static function () use (&$calls, &$pending, $initial, $fresh) {
            $calls++;
            if ($calls === 1) {
                return Create::promiseFor($initial);
            }
            $pending = new Promise\Promise();
            return $pending->then(static function () use ($fresh) {
                return $fresh;
            });
        };

        $p = CredentialProvider::memoize($f);

        $this->assertSame($initial, $p()->wait());
        $this->assertSame(1, $calls);

        // Move into the mandatory window (30s left: inside 60s mandatory).
        $_SERVER['aws_time'] = $now + 21600 - 30;

        // Caller A starts the refresh (still pending).
        $promiseA = $p();
        $this->assertSame(2, $calls, 'caller A started exactly one refresh');

        // Caller B arrives mid-flight. Mandatory rule: B joins the SAME
        // in-flight refresh rather than starting its own or taking cached.
        $promiseB = $p();
        $this->assertSame(2, $calls, 'caller B must join the in-flight refresh, not start another');

        // Resolve the single refresh. Both callers receive the fresh creds.
        $pending->resolve(null);
        $this->assertSame($fresh, $promiseA->wait(), 'caller A receives fresh credentials');
        $this->assertSame($fresh, $promiseB->wait(), 'caller B receives the same fresh credentials');
        $this->assertSame(2, $calls, 'source contacted exactly once for the shared refresh');

        unset($_SERVER['aws_time']);
    }

    /**
     * A refresh that returns credentials already past expiration is treated as
     * a failed refresh: the cached credentials are retained, the backoff is
     * applied, and the stale response is not adopted.
     */
    public function testMemoizeStaleRefreshResponseKeepsCachedCredentials(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;

        $initial = new Credentials('AKID1', 'secret1', null, $now + 21600, null, CredentialSources::STS_ASSUME_ROLE);
        $stale   = new Credentials('AKID2', 'secret2', null, $now - 5, null, CredentialSources::STS_ASSUME_ROLE); // already expired

        $calls = 0;
        $f = static function () use (&$calls, $initial, $stale) {
            $calls++;
            return Create::promiseFor($calls === 1 ? $initial : $stale);
        };

        $p = CredentialProvider::memoize($f);

        $this->assertSame($initial, $p()->wait());

        // Enter the advisory window and refresh. The source returns a stale
        // (already-expired) response, which is treated as a failed refresh and
        // emits a warning.
        $warning = null;
        set_error_handler(static function ($errno, $errstr) use (&$warning): bool {
            $warning = $errstr;
            return true;
        }, E_USER_WARNING);

        try {
            $_SERVER['aws_time'] = $now + 21600 - 800;
            $result = $p()->wait();
        } finally {
            restore_error_handler();
        }

        $this->assertSame(
            $initial,
            $result,
            'a stale refresh response is rejected and the cached credentials are retained'
        );
        $this->assertSame(2, $calls);
        $this->assertNotNull($warning, 'expected a failed-refresh warning');
        $this->assertStringContainsString('Credential refresh failed', $warning);
        $this->assertStringContainsString('expired credentials', $warning);

        unset($_SERVER['aws_time']);
    }

    public function testMemoizeRefreshWarningHasOnePeriodAfterSourceError(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;

        $initial = new Credentials('AKID1', 'secret1', null, $now + 21600, null, CredentialSources::STS_ASSUME_ROLE);

        $calls = 0;
        $f = static function () use (&$calls, $initial) {
            $calls++;
            return $calls === 1
                ? Create::promiseFor($initial)
                : Create::rejectionFor(new CredentialsException('STS is unavailable.'));
        };

        $p = CredentialProvider::memoize($f);
        $this->assertSame($initial, $p()->wait());

        $warning = null;
        set_error_handler(static function ($errno, $errstr) use (&$warning): bool {
            $warning = $errstr;
            return true;
        }, E_USER_WARNING);

        try {
            $_SERVER['aws_time'] = $now + 21600 - 800;
            $this->assertSame($initial, $p()->wait());
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }

        $this->assertStringContainsString(
            'Credential refresh failed: STS is unavailable. The SDK will',
            $warning
        );
        $this->assertStringNotContainsString('..', $warning);
    }

    /**
     * A refresh that returns credentials without an expiration is a failed
     * refresh when the cached credentials have one. The cached credentials are
     * kept, the backoff applies, and the source is retried after it.
     */
    public function testMemoizeRefreshWithoutExpirationKeepsCachedCredentials(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;

        $initial = new Credentials('AKID1', 'secret1', null, $now + 3600, null, CredentialSources::IMDS);
        $noExpiry = new Credentials('AKID2', 'secret2', null, null, null, CredentialSources::IMDS);
        $fresh = new Credentials('AKID3', 'secret3', null, $now + 7200, null, CredentialSources::IMDS);

        $calls = 0;
        $f = static function () use (&$calls, $initial, $noExpiry, $fresh) {
            $calls++;
            return Create::promiseFor([1 => $initial, 2 => $noExpiry][$calls] ?? $fresh);
        };
        $p = CredentialProvider::memoize($f);
        $this->assertSame($initial, $p()->wait());

        $warning = null;
        set_error_handler(static function ($errno, $errstr) use (&$warning): bool {
            $warning = $errstr;
            return true;
        }, E_USER_WARNING);
        try {
            // Mandatory window: the refresh returns no expiration.
            $_SERVER['aws_time'] = $now + 3600 - 30;
            $this->assertSame($initial, $p()->wait());
            $this->assertSame(2, $calls);
            $this->assertStringContainsString('without an expiration', $warning);

            // During the backoff the source is not called again.
            $this->assertSame($initial, $p()->wait());
            $this->assertSame(2, $calls);

            // After the backoff (at most 90 seconds this close to expiry) the
            // source is called again and its credentials are adopted.
            $_SERVER['aws_time'] = $now + 3600 - 30 + 91;
            $this->assertSame($fresh, $p()->wait());
            $this->assertSame(3, $calls);
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    /**
     * Credentials without an expiration on the initial fetch are constant, as
     * before. The source is not called again.
     */
    public function testMemoizeInitialFetchWithoutExpirationIsConstant(): void
    {
        $noExpiry = new Credentials('AKID1', 'secret1', null, null, null, CredentialSources::ECS);
        $calls = 0;
        $f = static function () use (&$calls, $noExpiry): PromiseInterface {
            $calls++;
            return Create::promiseFor($noExpiry);
        };
        $p = CredentialProvider::memoize($f);

        $this->assertSame($noExpiry, $p()->wait());
        $this->assertSame($noExpiry, $p()->wait());
        $this->assertSame(1, $calls);
    }

    /**
     * A nested wait() on the shared fetch promise rejects it before the
     * source answers, which skips the handlers that clear it. The next call
     * must reach the source again instead of getting the same rejection.
     */
    public function testMemoizeRecoversAfterNestedWaitOnSharedFetch(): void
    {
        $p = null;
        $calls = 0;
        $f = static function () use (&$p, &$calls) {
            if (++$calls > 1) {
                return Create::promiseFor(new Credentials('AKID2', 'secret2'));
            }
            $source = new Promise\Promise(static function () use (&$source, &$p): void {
                try {
                    $p()->wait();
                } catch (\Throwable $e) {
                }
                $source->resolve(new Credentials('AKID1', 'secret1'));
            });
            return $source;
        };
        $p = CredentialProvider::memoize($f);

        try {
            $p()->wait();
            $this->fail('Expected the nested wait() to reject the shared promise.');
        } catch (\Throwable $e) {
        }

        $this->assertSame('AKID2', $p()->wait()->getAccessKeyId());
        $this->assertSame(2, $calls);
    }

    public function testMemoizeRecoversAfterCancelOnSharedFetch(): void
    {
        $calls = 0;
        $f = static function () use (&$calls) {
            return ++$calls === 1
                ? new Promise\Promise()
                : Create::promiseFor(new Credentials('AKID2', 'secret2'));
        };
        $p = CredentialProvider::memoize($f);

        $p()->cancel();

        $this->assertSame('AKID2', $p()->wait()->getAccessKeyId());
        $this->assertSame(2, $calls);
    }

    public function testMemoizeRecoversAfterCancelOnSharedRefresh(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $calls = 0;
        $f = static function () use (&$calls, $now): PromiseInterface {
            $calls++;
            if ($calls === 1) {
                return Create::promiseFor(new Credentials(
                    'AKID1', 'secret1', null, $now + 30, null, CredentialSources::STS_ASSUME_ROLE
                ));
            }
            if ($calls === 2) {
                return new Promise\Promise();
            }
            return Create::promiseFor(new Credentials(
                'AKID3', 'secret3', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE
            ));
        };

        try {
            $p = CredentialProvider::memoize($f);
            $this->assertSame('AKID1', $p()->wait()->getAccessKeyId());

            // Within the mandatory window the caller gets the shared refresh.
            $p()->cancel();

            $this->assertSame('AKID3', $p()->wait()->getAccessKeyId());
            $this->assertSame(3, $calls);
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    /**
     * IMDS credentials without an expiration keep the previous behavior: they
     * expire in 5 to 10 minutes and are fetched again 60 seconds before that.
     * A failed refresh keeps them and backs off for 1 to 10 minutes.
     */
    public function testMemoizeImdsWithoutExpirationIsFetchedAgainAsBefore(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;

        $responses = [
            1 => Create::promiseFor(new Credentials('AKID1', 'secret1', null, null, null, CredentialSources::IMDS)),
            2 => Create::promiseFor(new Credentials('AKID2', 'secret2', null, null, null, CredentialSources::IMDS)),
            3 => Create::rejectionFor(new CredentialsException('IMDS is unavailable')),
            4 => Create::promiseFor(new Credentials('AKID4', 'secret4', null, $now + 7200, null, CredentialSources::IMDS)),
        ];
        $calls = 0;
        $f = static function () use (&$calls, $responses) {
            return $responses[++$calls];
        };
        $p = CredentialProvider::memoize($f);

        set_error_handler(static function (): bool {
            return true;
        }, E_USER_WARNING);
        try {
            $first = $p()->wait();
            $this->assertSame('AKID1', $first->getAccessKeyId());
            $this->assertGreaterThanOrEqual($now + 300, $first->getExpiration());
            $this->assertLessThanOrEqual($now + 600, $first->getExpiration());
            $this->assertSame($first, $p()->wait());
            $this->assertSame(1, $calls);

            // 60 seconds before the short expiration, IMDS is called again.
            $_SERVER['aws_time'] = $now = $first->getExpiration() - 60;
            $second = $p()->wait();
            $this->assertSame('AKID2', $second->getAccessKeyId());
            $this->assertGreaterThanOrEqual($now + 300, $second->getExpiration());
            $this->assertSame(2, $calls);

            // A failed refresh keeps the cached credentials.
            $_SERVER['aws_time'] = $now = $second->getExpiration() - 60;
            $this->assertSame($second, $p()->wait());
            $this->assertSame(3, $calls);

            // The backoff is at least 60 seconds and at most 10 minutes.
            $_SERVER['aws_time'] = $now + 59;
            $this->assertSame($second, $p()->wait());
            $this->assertSame(3, $calls);
            $_SERVER['aws_time'] = $now + 601;
            $this->assertSame('AKID4', $p()->wait()->getAccessKeyId());
            $this->assertSame(4, $calls);
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    /**
     * An SSO token that expired and could not be refreshed is recoverable
     * while the cached role credentials are valid: memoize() keeps them,
     * backs off and logs. Once they expire, it raises the error.
     */
    public function testMemoizeExpiredSsoTokenKeepsValidCachedCredentials(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;

        $initial = new Credentials('AKID1', 'secret1', null, $now + 3600, null, CredentialSources::PROFILE_SSO);
        $expiredToken = new NonRecoverableCredentialsException(
            'The SSO token for profile default has expired and could not be refreshed. Please run `aws sso login`.',
            0,
            new \Aws\Exception\SsoTokenExpiredException('Cached SSO token returned an expired token')
        );

        $calls = 0;
        $f = static function () use (&$calls, $initial, $expiredToken) {
            $calls++;
            return $calls === 1
                ? Create::promiseFor($initial)
                : Create::rejectionFor($expiredToken);
        };
        $p = CredentialProvider::memoize($f);
        $this->assertSame($initial, $p()->wait());

        $warning = null;
        set_error_handler(static function ($errno, $errstr) use (&$warning): bool {
            $warning = $errstr;
            return true;
        }, E_USER_WARNING);
        try {
            // Advisory window: the role credentials are still valid.
            $_SERVER['aws_time'] = $now + 3600 - 600;
            $this->assertSame($initial, $p()->wait());
            $this->assertSame(2, $calls);
            $this->assertStringContainsString('could not be refreshed', $warning);

            // The role credentials have expired: the error is raised.
            $_SERVER['aws_time'] = $now + 3600 + 600;
            try {
                $p()->wait();
                $this->fail('Expected the expired SSO token error.');
            } catch (NonRecoverableCredentialsException $e) {
                $this->assertSame($expiredToken, $e);
            }
            $this->assertSame(3, $calls);
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    /**
     * An SSO token that expired and could not be refreshed raises on the
     * initial fetch, since there are no cached role credentials.
     */
    public function testMemoizeExpiredSsoTokenRaisesOnInitialFetch(): void
    {
        $expiredToken = new NonRecoverableCredentialsException(
            'The SSO token for profile default has expired and could not be refreshed. Please run `aws sso login`.',
            0,
            new \Aws\Exception\SsoTokenExpiredException('Cached SSO token returned an expired token')
        );
        $p = CredentialProvider::memoize(static function () use ($expiredToken): PromiseInterface {
            return Create::rejectionFor($expiredToken);
        });

        try {
            $p()->wait();
            $this->fail('Expected the expired SSO token error.');
        } catch (NonRecoverableCredentialsException $e) {
            $this->assertSame($expiredToken, $e);
        }
    }

    /**
     * The failed-refresh warning is emitted once per failed refresh attempt,
     * not once per caller that reads the cached credentials during the backoff.
     */
    public function testMemoizeFailedRefreshLogsOncePerAttempt(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;

        $initial = new Credentials('AKID1', 'secret1', null, $now + 21600, null, CredentialSources::STS_ASSUME_ROLE);

        $calls = 0;
        $f = static function () use (&$calls, $initial): PromiseInterface {
            $calls++;
            if ($calls === 1) {
                return Create::promiseFor($initial);
            }
            return Create::rejectionFor(new CredentialsException('source down'));
        };

        $warnings = 0;
        $message = null;
        set_error_handler(static function ($errno, $errstr) use (&$warnings, &$message): bool {
            $warnings++;
            $message = $errstr;
            return true;
        }, E_USER_WARNING);

        try {
            $p = CredentialProvider::memoize($f);
            $this->assertSame($initial, $p()->wait());

            // Enter the advisory window. The refresh fails and the backoff is set.
            $_SERVER['aws_time'] = $now + 21600 - 800;
            $this->assertSame($initial, $p()->wait(), 'failed refresh falls back to cached');

            // Subsequent calls within the backoff return cached without
            // contacting the source and without re-logging.
            $this->assertSame($initial, $p()->wait());
            $this->assertSame($initial, $p()->wait());

            $this->assertSame(2, $calls, 'source contacted once for the failed refresh, then gated by backoff');
            $this->assertSame(1, $warnings, 'the failed-refresh warning is emitted exactly once');
            $this->assertStringContainsString('Credential refresh failed', $message);
            $this->assertStringContainsString('continue using cached credentials', $message);
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizeFailedRefreshErrorHandlerCannotInterruptFallback(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;

        $initial = new Credentials('AKID1', 'secret1', null, $now + 21600, null, CredentialSources::STS_ASSUME_ROLE);
        $calls = 0;
        $f = static function () use (&$calls, $initial): PromiseInterface {
            $calls++;
            if ($calls === 1) {
                return Create::promiseFor($initial);
            }
            return Create::rejectionFor(new CredentialsException('source down'));
        };

        $logPath = $this->createTempDir('aws_error_log_') . '/error.log';
        $previousErrorLog = ini_set('error_log', $logPath);
        $this->assertNotFalse($previousErrorLog);

        $p = CredentialProvider::memoize($f);
        $this->assertSame($initial, $p()->wait());

        set_error_handler(
            static function ($severity, $message, $file, $line): void {
                throw new \ErrorException($message, 0, $severity, $file, $line);
            },
            E_USER_WARNING
        );

        try {
            $_SERVER['aws_time'] = $now + 21600 - 800;
            $result = $p()->wait();
        } finally {
            restore_error_handler();
            ini_set('error_log', $previousErrorLog);
            unset($_SERVER['aws_time']);
        }

        $this->assertSame($initial, $result);
        $this->assertSame(2, $calls);
        $this->assertStringContainsString(
            'Credential refresh failed: source down',
            file_get_contents($logPath)
        );
    }

    public function testMemoizeStartsBackoffWhenDelayedRefreshFails(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $initial = new Credentials('initial', 'secret', null, $now + 30, null, CredentialSources::STS_ASSUME_ROLE);
        $fresh = new Credentials('fresh', 'secret', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE);
        $pending = new Promise\Promise();
        $calls = 0;
        $source = static function () use (&$calls, $initial, $fresh, $pending): PromiseInterface {
            $calls++;
            if ($calls === 1) {
                return Create::promiseFor($initial);
            }
            if ($calls === 2) {
                return $pending;
            }
            return Create::promiseFor($fresh);
        };
        $provider = CredentialProvider::memoize($source);
        set_error_handler(static function (): bool { return true; }, E_USER_WARNING);

        try {
            $this->assertSame($initial, $provider()->wait());
            $refresh = $provider();
            $_SERVER['aws_time'] = $now + 100;
            $pending->reject(new CredentialsException('source down'));

            $this->assertSame($initial, $refresh->wait());
            $this->assertSame($initial, $provider()->wait());
            $this->assertSame(2, $calls);

            $_SERVER['aws_time'] = $now + 200;
            $this->assertSame($fresh, $provider()->wait());
            $this->assertSame(3, $calls);
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizeCachesDelayedNonRecoverableErrorFromCompletion(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $initial = new Credentials('initial', 'secret', null, $now + 30, null, CredentialSources::STS_ASSUME_ROLE);
        $fresh = new Credentials('fresh', 'secret', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE);
        $pending = new Promise\Promise();
        $error = new NonRecoverableCredentialsException('customer action required');
        $calls = 0;
        $source = static function () use (
            &$calls,
            $initial,
            $fresh,
            $pending
        ): PromiseInterface {
            $calls++;
            if ($calls === 1) {
                return Create::promiseFor($initial);
            }
            if ($calls === 2) {
                return $pending;
            }
            return Create::promiseFor($fresh);
        };
        $provider = CredentialProvider::memoize($source);

        try {
            $this->assertSame($initial, $provider()->wait());
            $refresh = $provider();
            $_SERVER['aws_time'] = $now + 10;
            $pending->reject($error);

            try {
                $refresh->wait();
                $this->fail('Expected a non-recoverable credentials error.');
            } catch (NonRecoverableCredentialsException $e) {
                $this->assertSame($error, $e);
            }

            try {
                $provider()->wait();
                $this->fail('Expected the cached non-recoverable credentials error.');
            } catch (NonRecoverableCredentialsException $e) {
                $this->assertSame($error, $e);
            }
            $this->assertSame(2, $calls);

            $_SERVER['aws_time'] = $now + 16;
            $this->assertSame($fresh, $provider()->wait());
            $this->assertSame(3, $calls);
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizeCachesDelayedInitialNonRecoverableErrorFromCompletion(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $fresh = new Credentials('fresh', 'secret', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE);
        $pending = new Promise\Promise();
        $error = new NonRecoverableCredentialsException('customer action required');
        $calls = 0;
        $source = static function () use (&$calls, $fresh, $pending) {
            $calls++;
            return $calls === 1
                ? $pending
                : Create::promiseFor($fresh);
        };
        $provider = CredentialProvider::memoize($source);

        try {
            $initialFetch = $provider();
            $_SERVER['aws_time'] = $now + 10;
            $pending->reject($error);

            try {
                $initialFetch->wait();
                $this->fail('Expected a non-recoverable credentials error.');
            } catch (NonRecoverableCredentialsException $e) {
                $this->assertSame($error, $e);
            }

            try {
                $provider()->wait();
                $this->fail('Expected the cached non-recoverable credentials error.');
            } catch (NonRecoverableCredentialsException $e) {
                $this->assertSame($error, $e);
            }
            $this->assertSame(1, $calls);

            $_SERVER['aws_time'] = $now + 16;
            $this->assertSame($fresh, $provider()->wait());
            $this->assertSame(2, $calls);
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizeRejectsRefreshResponseExpiredBeforeCompletion(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $initial = new Credentials('initial', 'secret', null, $now + 30, null, CredentialSources::STS_ASSUME_ROLE);
        $expiredAtCompletion = new Credentials(
            'expired',
            'secret',
            null,
            $now + 10,
            null,
            CredentialSources::STS_ASSUME_ROLE
        );
        $pending = new Promise\Promise();
        $calls = 0;
        $source = static function () use (
            &$calls,
            $initial,
            $pending
        ) {
            $calls++;
            return $calls === 1
                ? Create::promiseFor($initial)
                : $pending;
        };
        $provider = CredentialProvider::memoize($source);
        set_error_handler(static function (): bool { return true; }, E_USER_WARNING);

        try {
            $this->assertSame($initial, $provider()->wait());
            $refresh = $provider();
            $_SERVER['aws_time'] = $now + 20;
            $pending->resolve($expiredAtCompletion);

            $this->assertSame($initial, $refresh->wait());
            $this->assertSame($initial, $provider()->wait());
            $this->assertSame(2, $calls);
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizeComputesAdvisoryWindowAtRefreshCompletion(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $initial = new Credentials('initial', 'secret', null, $now + 30, null, CredentialSources::STS_ASSUME_ROLE);
        $refreshed = new Credentials('refreshed', 'secret', null, $now + 1230, null, CredentialSources::STS_ASSUME_ROLE);
        $fresh = new Credentials('fresh', 'secret', null, $now + 7200, null, CredentialSources::STS_ASSUME_ROLE);
        $pending = new Promise\Promise();
        $calls = 0;
        $source = static function () use (
            &$calls,
            $initial,
            $fresh,
            $pending
        ): PromiseInterface {
            $calls++;
            if ($calls === 1) {
                return Create::promiseFor($initial);
            }
            if ($calls === 2) {
                return $pending;
            }
            return Create::promiseFor($fresh);
        };
        $provider = CredentialProvider::memoize($source);

        try {
            $this->assertSame($initial, $provider()->wait());
            $refresh = $provider();
            $_SERVER['aws_time'] = $now + 60;
            $pending->resolve($refreshed);
            $this->assertSame($refreshed, $refresh->wait());

            $_SERVER['aws_time'] = $refreshed->getExpiration() - 600;
            $this->assertSame($refreshed, $provider()->wait());
            $this->assertSame(2, $calls);

            $_SERVER['aws_time'] = $refreshed->getExpiration() - 299;
            $this->assertSame($fresh, $provider()->wait());
            $this->assertSame(3, $calls);
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizeWrapsSynchronousInitialThrowAsNoCredentialsException(): void
    {
        $error = new CredentialsException('source down');
        $provider = CredentialProvider::memoize(static function () use ($error): void {
            throw $error;
        });

        try {
            $provider()->wait();
            $this->fail('Expected a NoCredentialsException.');
        } catch (NoCredentialsException $e) {
            $this->assertSame($error, $e->getPrevious());
        }
    }

    public function testMemoizeCachesSynchronousInitialNonRecoverableThrow(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $error = new NonRecoverableCredentialsException('customer action required');
        $calls = 0;
        $provider = CredentialProvider::memoize(
            static function () use (&$calls, $error): void {
                $calls++;
                throw $error;
            }
        );

        try {
            foreach ([0, 1] as $attempt) {
                try {
                    $provider()->wait();
                    $this->fail('Expected a non-recoverable credentials error.');
                } catch (NonRecoverableCredentialsException $e) {
                    $this->assertSame($error, $e);
                }
            }
            $this->assertSame(1, $calls, 'the second call must use the cached error');

            $_SERVER['aws_time'] = $now + 6;
            try {
                $provider()->wait();
                $this->fail('Expected the error again once the cache expired.');
            } catch (NonRecoverableCredentialsException $e) {
                $this->assertSame(2, $calls);
            }
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizeKeepsCachedCredentialsWhenRefreshThrowsSynchronously(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $initial = new Credentials('initial', 'secret', null, $now + 30, null, CredentialSources::STS_ASSUME_ROLE);
        $fresh = new Credentials('fresh', 'secret', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE);
        $calls = 0;
        $provider = CredentialProvider::memoize(
            static function () use (&$calls, $initial, $fresh): PromiseInterface {
                $calls++;
                if ($calls === 1) {
                    return Create::promiseFor($initial);
                }
                if ($calls === 2) {
                    throw new CredentialsException('source down');
                }
                return Create::promiseFor($fresh);
            }
        );
        set_error_handler(static function (): bool { return true; }, E_USER_WARNING);

        try {
            $this->assertSame($initial, $provider()->wait());
            $this->assertSame($initial, $provider()->wait());
            $this->assertSame(2, $calls);

            $this->assertSame($initial, $provider()->wait());
            $this->assertSame(2, $calls, 'backoff must block another source call');

            $_SERVER['aws_time'] = $now + 200;
            $this->assertSame($fresh, $provider()->wait());
            $this->assertSame(3, $calls);
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizeCachesSynchronousRefreshNonRecoverableThrow(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $initial = new Credentials('initial', 'secret', null, $now + 30, null, CredentialSources::STS_ASSUME_ROLE);
        $fresh = new Credentials('fresh', 'secret', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE);
        $error = new NonRecoverableCredentialsException('customer action required');
        $calls = 0;
        $provider = CredentialProvider::memoize(
            static function () use (&$calls, $initial, $fresh, $error): PromiseInterface {
                $calls++;
                if ($calls === 1) {
                    return Create::promiseFor($initial);
                }
                if ($calls === 2) {
                    throw $error;
                }
                return Create::promiseFor($fresh);
            }
        );

        try {
            $this->assertSame($initial, $provider()->wait());

            foreach ([0, 1] as $attempt) {
                try {
                    $provider()->wait();
                    $this->fail('Expected a non-recoverable credentials error.');
                } catch (NonRecoverableCredentialsException $e) {
                    $this->assertSame($error, $e);
                }
            }
            $this->assertSame(2, $calls, 'the second call must use the cached error');

            $_SERVER['aws_time'] = $now + 6;
            $this->assertSame($fresh, $provider()->wait());
            $this->assertSame(3, $calls);
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public static function advisoryWindowBoundaryProvider(): array
    {
        return [
            '20 minutes selects the 5 minute window' => [1200, 300],
            'just over 20 minutes selects the 15 minute window' => [1201, 900],
            'just under 90 minutes selects the 15 minute window' => [5399, 900],
            '90 minutes selects the 60 minute window' => [5400, 3600],
        ];
    }

    #[DataProvider('advisoryWindowBoundaryProvider')]
    public function testMemoizeAdvisoryWindowTierBoundaries(
        int $lifetime,
        int $window
    ): void {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $calls = 0;
        $provider = CredentialProvider::memoize(
            static function () use (&$calls, $lifetime, $now) {
                $calls++;
                return Create::promiseFor(
                    new Credentials('key' . $calls, 'secret', null, $now + $lifetime, null, CredentialSources::STS_ASSUME_ROLE)
                );
            }
        );

        try {
            $provider()->wait();

            // One second before the window opens, nothing is refreshed.
            $_SERVER['aws_time'] = $now + $lifetime - $window - 1;
            $provider()->wait();
            $this->assertSame(1, $calls);

            // The window is inclusive, so it opens exactly $window seconds out.
            $_SERVER['aws_time'] = $now + $lifetime - $window;
            $provider()->wait();
            $this->assertSame(2, $calls);
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizeDoesNotRecomputeAdvisoryWindowAfterFailedRefresh(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $expiration = $now + 21600;
        $calls = 0;
        $provider = CredentialProvider::memoize(
            static function () use (&$calls, $expiration, $now) {
                $calls++;
                if ($calls === 2) {
                    return Create::rejectionFor(new CredentialsException('source down'));
                }
                return Create::promiseFor(
                    new Credentials('key' . $calls, 'secret', null, $expiration, null, CredentialSources::STS_ASSUME_ROLE)
                );
            }
        );
        set_error_handler(static function (): bool { return true; }, E_USER_WARNING);

        try {
            // Six hour credentials use the 60 minute window.
            $provider()->wait();

            // 3000 seconds left is inside it, and the refresh fails.
            $_SERVER['aws_time'] = $expiration - 3000;
            $provider()->wait();
            $this->assertSame(2, $calls);

            // After the longest possible backoff, 2300 seconds are left. That
            // is still inside the original window. A window recomputed from the
            // remaining lifetime would be 15 minutes and skip this refresh.
            $_SERVER['aws_time'] = $expiration - 3000 + 700;
            $provider()->wait();
            $this->assertSame(3, $calls);
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    public static function backoffBoundsProvider(): array
    {
        // [credential lifetime, seconds after the first fetch when the
        // refresh fails, longest backoff the SEP allows at that point]
        return [
            'expired credentials' => [900, 910, 90],
            '200 seconds left' => [900, 700, 100],
            '1000 seconds left' => [21600, 21600 - 1000, 500],
            '3000 seconds left, capped at 10 minutes' => [21600, 21600 - 3000, 600],
        ];
    }

    #[DataProvider('backoffBoundsProvider')]
    public function testMemoizeRefreshBackoffStaysWithinSepBounds(
        int $lifetime,
        int $failureOffset,
        int $longestBackoff
    ): void {
        $now = 1000000000;
        set_error_handler(static function (): bool { return true; }, E_USER_WARNING);

        try {
            // The delay is random, so repeat to cover both ends of the range.
            for ($run = 0; $run < 25; $run++) {
                $_SERVER['aws_time'] = $now;
                $calls = 0;
                $provider = CredentialProvider::memoize(
                    static function () use (&$calls, $lifetime, $now) {
                        $calls++;
                        if ($calls === 2) {
                            return Create::rejectionFor(
                                new CredentialsException('source down')
                            );
                        }
                        return Create::promiseFor(new Credentials(
                            'key' . $calls,
                            'secret',
                            null,
                            $now + $lifetime,
                            null,
                            CredentialSources::STS_ASSUME_ROLE
                        ));
                    }
                );

                $provider()->wait();
                $_SERVER['aws_time'] = $now + $failureOffset;
                $provider()->wait();
                $this->assertSame(2, $calls);

                // The shortest backoff is 60 seconds.
                $_SERVER['aws_time'] = $now + $failureOffset + 59;
                $provider()->wait();
                $this->assertSame(2, $calls, 'blocked before the minimum backoff');

                // After the longest backoff the source is tried again.
                $_SERVER['aws_time'] = $now + $failureOffset + $longestBackoff + 1;
                $provider()->wait();
                $this->assertSame(3, $calls, 'retried after the maximum backoff');
            }
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    public static function invalidSourceResponseProvider(): array
    {
        return [
            'null' => [null],
            'string' => ['not credentials'],
            'array' => [['key' => 'k', 'secret' => 's']],
        ];
    }

    #[DataProvider('invalidSourceResponseProvider')]
    public function testMemoizeTreatsInvalidInitialResponseAsNoCredentials($response): void
    {
        $valid = new Credentials('valid', 'secret', null, time() + 3600, null, CredentialSources::STS_ASSUME_ROLE);
        $calls = 0;
        $provider = CredentialProvider::memoize(
            static function () use (&$calls, $response, $valid) {
                $calls++;
                return Create::promiseFor($calls === 1 ? $response : $valid);
            }
        );

        try {
            $provider()->wait();
            $this->fail('Expected a NoCredentialsException.');
        } catch (NoCredentialsException $e) {
            $this->assertStringContainsString('did not return credentials', $e->getMessage());
        }

        // The failed fetch must not leave the provider stuck.
        $this->assertSame($valid, $provider()->wait());
        $this->assertSame(2, $calls);
    }

    #[DataProvider('invalidSourceResponseProvider')]
    public function testMemoizeKeepsCachedCredentialsWhenRefreshReturnsInvalidResponse(
        $response
    ): void {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $initial = new Credentials('initial', 'secret', null, $now + 30, null, CredentialSources::STS_ASSUME_ROLE);
        $fresh = new Credentials('fresh', 'secret', null, $now + 3600, null, CredentialSources::STS_ASSUME_ROLE);
        $calls = 0;
        $provider = CredentialProvider::memoize(
            static function () use (&$calls, $initial, $fresh, $response) {
                $calls++;
                if ($calls === 1) {
                    return Create::promiseFor($initial);
                }
                return Create::promiseFor($calls === 2 ? $response : $fresh);
            }
        );
        set_error_handler(static function (): bool { return true; }, E_USER_WARNING);

        try {
            $this->assertSame($initial, $provider()->wait());

            // The invalid response is a failed refresh: cached credentials are
            // returned and the backoff applies.
            $this->assertSame($initial, $provider()->wait());
            $this->assertSame($initial, $provider()->wait());
            $this->assertSame(2, $calls);

            // The failure must not leave the provider stuck.
            $_SERVER['aws_time'] = $now + 200;
            $this->assertSame($fresh, $provider()->wait());
            $this->assertSame(3, $calls);
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    public function testCallsDefaultsCreds(): void
    {
        $k = getenv(CredentialProvider::ENV_KEY);
        $s = getenv(CredentialProvider::ENV_SECRET);
        putenv(CredentialProvider::ENV_KEY . '=abc');
        putenv(CredentialProvider::ENV_SECRET . '=123');
        $provider = CredentialProvider::defaultProvider();
        $creds = $provider()->wait();
        putenv(CredentialProvider::ENV_KEY . "={$k}");
        putenv(CredentialProvider::ENV_SECRET . "={$s}");
        $this->assertSame('abc', $creds->getAccessKeyId());
        $this->assertSame('123', $creds->getSecretKey());
    }

    public function testCachesCacheableInDefaultChain(): void
    {
        $this->createAwsHome();
        
        $cacheable = [
            'web_identity',
            'sso',
            'process_credentials',
            'process_config',
            'ecs',
            'instance'
        ];

        $credsForCache = new Credentials('foo', 'bar', 'baz', PHP_INT_MAX, null, CredentialSources::STS_ASSUME_ROLE);
        foreach ($cacheable as $provider) {
            if ($provider === 'ecs') {
                putenv('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI=/latest');
            }
            $cache = new LruArrayCache();
            $cache->set('aws_cached_' . $provider . '_credentials', $credsForCache);
            $credentials = call_user_func(CredentialProvider::defaultProvider([
                'credentials' => $cache,
            ]))->wait();

            $this->assertSame($credsForCache->getAccessKeyId(), $credentials->getAccessKeyId());
            $this->assertSame($credsForCache->getSecretKey(), $credentials->getSecretKey());

            // reset ECS env between iterations to avoid bleeding state
            putenv('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI=');
            unset($_SERVER['AWS_CONTAINER_CREDENTIALS_RELATIVE_URI']);
        }
    }

    public function testCachesAsPartOfDefaultChain(): void
    {
        $this->createAwsHome();
        
        $instanceCredential = new Credentials(
            'instance_foo',
            'instance_bar',
            'instance_baz',
            PHP_INT_MAX
        );
        $ecsCredential = new Credentials(
            'ecs_foo',
            'ecs_bar',
            'ecs_baz',
            PHP_INT_MAX
        );

        $cache = new LruArrayCache;
        $cache->set('aws_cached_instance_credentials', $instanceCredential);
        $cache->set('aws_cached_ecs_credentials', $ecsCredential);

        $credentials = call_user_func(CredentialProvider::defaultProvider([
            'credentials' => $cache,
        ]))->wait();
        $this->assertSame(
            $instanceCredential->getAccessKeyId(),
            $credentials->getAccessKeyId()
        );
        $this->assertSame(
            $instanceCredential->getSecretKey(),
            $credentials->getSecretKey()
        );

        // Switch to ECS path (relative URI)
        putenv('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI=/latest');

        $credentials = call_user_func(CredentialProvider::defaultProvider([
            'credentials' => $cache,
        ]))->wait();

        $this->assertSame(
            $ecsCredential->getAccessKeyId(),
            $credentials->getAccessKeyId()
        );
        $this->assertSame(
            $ecsCredential->getSecretKey(),
            $credentials->getSecretKey()
        );

        // Full URI + auth token path
        putenv('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI='); // clear relative
        putenv('AWS_CONTAINER_CREDENTIALS_FULL_URI=http://localhost/test/metadata');
        putenv('AWS_CONTAINER_AUTHORIZATION_TOKEN=1AAA+BBBBB=');

        $credentials = call_user_func(CredentialProvider::defaultProvider([
            'credentials' => $cache,
        ]))->wait();

        $this->assertSame(
            $ecsCredential->getAccessKeyId(),
            $credentials->getAccessKeyId()
        );
        $this->assertSame($ecsCredential->getSecretKey(), $credentials->getSecretKey());
    }

    public function testChainMovesPastNonRecoverableError(): void
    {
        $nextCalls = 0;
        $chain = CredentialProvider::chain(
            static function (): PromiseInterface {
                return Create::rejectionFor(
                    new NonRecoverableCredentialsException('customer action required')
                );
            },
            static function () use (&$nextCalls): PromiseInterface {
                $nextCalls++;
                return Create::promiseFor(new Credentials('foo', 'bar'));
            }
        );

        $this->assertSame('foo', $chain()->wait()->getAccessKeyId());
        $this->assertSame(1, $nextCalls);
    }

    public function testChainRaisesNonRecoverableErrorWhenEveryProviderFails(): void
    {
        $error = new NonRecoverableCredentialsException('customer action required');
        $chain = CredentialProvider::chain(
            static function (): PromiseInterface {
                return Create::rejectionFor(new CredentialsException('not configured'));
            },
            static function () use ($error): PromiseInterface {
                return Create::rejectionFor($error);
            },
            static function (): PromiseInterface {
                return Create::rejectionFor(new CredentialsException(
                    'Error in retrieving assume role credentials.',
                    0,
                    new StsException('timed out', new Command('AssumeRole'), ['code' => 'RequestTimeout'])
                ));
            },
            static function (): PromiseInterface {
                return Create::rejectionFor(
                    new NonRecoverableCredentialsException('later non-recoverable error')
                );
            }
        );

        try {
            $chain()->wait();
            $this->fail('Expected the non-recoverable error.');
        } catch (NonRecoverableCredentialsException $e) {
            $this->assertSame($error, $e);
        }
    }

    public function testChainReportsSourceErrorWhenEveryProviderFails(): void
    {
        $sourceError = new CredentialsException(
            'Error in retrieving assume role credentials.',
            0,
            new StsException('timed out', new Command('AssumeRole'), ['code' => 'RequestTimeout'])
        );
        $chain = CredentialProvider::chain(
            static function (): PromiseInterface {
                return Create::rejectionFor(new CredentialsException('not configured'));
            },
            static function () use ($sourceError): PromiseInterface {
                return Create::rejectionFor($sourceError);
            },
            static function (): PromiseInterface {
                return Create::rejectionFor(new CredentialsException('EC2 metadata service access disabled'));
            }
        );

        try {
            $chain()->wait();
            $this->fail('Expected the chain to fail.');
        } catch (CredentialsException $e) {
            $this->assertSame($sourceError, $e);
        }
    }

    public function testChainReportsLastErrorWhenNoSourceWasReached(): void
    {
        $last = new CredentialsException('EC2 metadata service access disabled');
        $chain = CredentialProvider::chain(
            static function (): PromiseInterface {
                return Create::rejectionFor(new CredentialsException('not configured'));
            },
            static function () use ($last): PromiseInterface {
                return Create::rejectionFor($last);
            }
        );

        try {
            $chain()->wait();
            $this->fail('Expected the chain to fail.');
        } catch (CredentialsException $e) {
            $this->assertSame($last, $e);
        }
    }

    public function testDefaultProviderReportsRoleProfileSourceError(): void
    {
        $this->createDefaultRoleProfile();
        putenv('AWS_EC2_METADATA_DISABLED=true');
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'retries' => 0,
            'handler' => static function (): PromiseInterface {
                return Create::rejectionFor(new StsException(
                    'service unavailable',
                    new Command('AssumeRole'),
                    ['code' => 'ServiceUnavailable']
                ));
            },
        ]);

        try {
            $provider = CredentialProvider::defaultProvider(['stsClient' => $sts]);
            try {
                $provider()->wait();
                $this->fail('Expected NoCredentialsException.');
            } catch (NoCredentialsException $e) {
                // The STS failure is reported, not the instance profile
                // provider's "access disabled" error from the end of the chain.
                $this->assertInstanceOf(StsException::class, $e->getPrevious());
                $this->assertStringContainsString('service unavailable', $e->getMessage());
            }
        } finally {
            putenv('AWS_EC2_METADATA_DISABLED');
        }
    }

    public function testDefaultProviderRaisesNonRecoverableRoleProfileError(): void
    {
        $this->createDefaultRoleProfile();
        putenv('AWS_EC2_METADATA_DISABLED=true');
        $stsCalls = 0;
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'retries' => 0,
            'handler' => static function () use (&$stsCalls): PromiseInterface {
                $stsCalls++;
                return Create::rejectionFor(new StsException(
                    'access denied',
                    new Command('AssumeRole'),
                    ['code' => 'AccessDenied']
                ));
            },
        ]);

        try {
            $provider = CredentialProvider::defaultProvider(['stsClient' => $sts]);
            try {
                $provider()->wait();
                $this->fail('Expected a non-recoverable STS error.');
            } catch (NonRecoverableCredentialsException $e) {
                $this->assertInstanceOf(StsException::class, $e->getPrevious());
            }
            // The error is cached for 1 to 5 seconds, so STS is not called again.
            try {
                $provider()->wait();
                $this->fail('Expected the cached non-recoverable error.');
            } catch (NonRecoverableCredentialsException $e) {
            }
            $this->assertSame(1, $stsCalls);
        } finally {
            putenv('AWS_EC2_METADATA_DISABLED');
        }
    }

    public function testDefaultProviderMovesPastNonRecoverableRoleProfileError(): void
    {
        $this->createDefaultRoleProfile();
        putenv('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI=/credentials');
        $stsCalls = 0;
        $sts = new StsClient([
            'region' => 'us-west-2',
            'version' => 'latest',
            'credentials' => false,
            'retries' => 0,
            'handler' => static function () use (&$stsCalls): PromiseInterface {
                $stsCalls++;
                return Create::rejectionFor(new StsException(
                    'access denied',
                    new Command('AssumeRole'),
                    ['code' => 'AccessDenied']
                ));
            },
        ]);
        $ecsCalls = 0;
        $ecsClient = static function () use (&$ecsCalls): PromiseInterface {
            $ecsCalls++;
            return Create::promiseFor(new Response(200, [], json_encode([
                'AccessKeyId' => 'ecsKey',
                'SecretAccessKey' => 'ecsSecret',
                'Token' => 'ecsToken',
                'Expiration' => gmdate('c', time() + 3600),
            ])));
        };

        try {
            $provider = CredentialProvider::defaultProvider([
                'stsClient' => $sts,
                'client' => $ecsClient,
            ]);
            // As before, the chain moves on to the container provider.
            $this->assertSame('ecsKey', $provider()->wait()->getAccessKeyId());
            $this->assertSame(1, $stsCalls);
            $this->assertSame(1, $ecsCalls);
        } finally {
            putenv('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI=');
            unset($_SERVER['AWS_CONTAINER_CREDENTIALS_RELATIVE_URI']);
        }
    }

    public static function outOfScopeSourceProvider(): array
    {
        return [
            'credential_process' => [CredentialSources::PROFILE_PROCESS],
            'customer-provided (no source)' => [null],
        ];
    }

    #[DataProvider('outOfScopeSourceProvider')]
    public function testMemoizeKeepsPreviousBehaviorForOutOfScopeSources(?string $source): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $calls = 0;
        $first = new Credentials('first', 'secret', null, $now + 900, null, $source);
        $second = new Credentials('second', 'secret', null, $now + 1800, null, $source);
        $provider = CredentialProvider::memoize(
            static function () use (&$calls, $first, $second): PromiseInterface {
                $calls++;
                if ($calls === 1) {
                    return Create::promiseFor($first);
                }
                if ($calls === 2) {
                    return Create::rejectionFor(new CredentialsException('source down'));
                }
                return Create::promiseFor($second);
            }
        );

        try {
            $this->assertSame($first, $provider()->wait());

            // Inside the 5-minute advisory window but outside the previous
            // 60-second window, so the provider does not refresh.
            $_SERVER['aws_time'] = $now + 900 - 120;
            $this->assertSame($first, $provider()->wait());
            $this->assertSame(1, $calls);

            // Within 60 seconds of expiry, so the provider refreshes. The
            // failure is raised and the cache is cleared.
            $_SERVER['aws_time'] = $now + 900 - 30;
            try {
                $provider()->wait();
                $this->fail('Expected the refresh error.');
            } catch (CredentialsException $e) {
                $this->assertSame('source down', $e->getMessage());
            }
            $this->assertSame(2, $calls);

            // The cache was cleared, so the next call fetches again at once.
            $this->assertSame($second, $provider()->wait());
            $this->assertSame(3, $calls);
        } finally {
            unset($_SERVER['aws_time']);
        }
    }

    public function testMemoizeUsesLifecycleForInScopeSources(): void
    {
        $now = 1000000000;
        $_SERVER['aws_time'] = $now;
        $calls = 0;
        $first = new Credentials('first', 'secret', null, $now + 900, null, CredentialSources::STS_ASSUME_ROLE);
        $provider = CredentialProvider::memoize(
            static function () use (&$calls, $first) {
                $calls++;
                return $calls === 1
                    ? Create::promiseFor($first)
                    : Create::rejectionFor(new CredentialsException('source down'));
            }
        );
        set_error_handler(static function (): bool { return true; }, E_USER_WARNING);

        try {
            $this->assertSame($first, $provider()->wait());
            $_SERVER['aws_time'] = $now + 900 - 120;
            // The advisory refresh fails and the cached credentials are returned.
            $this->assertSame($first, $provider()->wait());
            $this->assertSame(2, $calls);
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    public function testChainsCredentials(): void
    {
        $awsDir = $this->createTempDir('aws_') . '/.aws';
        mkdir($awsDir, 0777, true);

        $ini = "[default]\naws_access_key_id = foo\naws_secret_access_key = baz\n[foo]";
        file_put_contents($awsDir . '/credentials', $ini);
        putenv('HOME=' . dirname($awsDir));

        $a = CredentialProvider::ini('foo');
        $b = CredentialProvider::ini();
        $c = function (): void { $this->fail('Should not have called'); };

        $provider = CredentialProvider::chain($a, $b, $c);
        $creds = $provider()->wait();

        $this->assertSame('foo', $creds->getAccessKeyId());
        $this->assertSame('baz', $creds->getSecretKey());
    }

    public function testProcessCredentialDefaultChain(): void
    {
        $awsDir = $this->createTempDir('aws_') . '/.aws';
        mkdir($awsDir, 0777, true);
        if (PHP_OS_FAMILY === 'Windows') {
            $credentialsIni = <<<EOT
[default]
credential_process = echo {"AccessKeyId":"credentialsFoo","SecretAccessKey":"bar","Version":1}
EOT;
        } else {
            $credentialsIni = <<<EOT
[default]
credential_process = echo '{"AccessKeyId":"credentialsFoo","SecretAccessKey":"bar","Version":1}'
EOT;
        }

        file_put_contents($awsDir . '/credentials', $credentialsIni);
        putenv('HOME=' . dirname($awsDir));
        $provider = CredentialProvider::defaultProvider();
        $creds = $provider()->wait();

        $this->assertSame('credentialsFoo', $creds->getAccessKeyId());
    }

    public static function defaultConfigProfileSectionProvider(): array
    {
        return [
            ['default'],
            ['profile default'],
        ];
    }

    #[DataProvider('defaultConfigProfileSectionProvider')]
    public function testProcessCredentialConfigDefaultChain(string $section): void
    {
        $awsDir = $this->createTempDir('aws_') . '/.aws';
        mkdir($awsDir, 0777, true);
        $json = '{"AccessKeyId":"configFoo","SecretAccessKey":"baz","Version":1}';
        if (PHP_OS_FAMILY === 'Windows') {
            $credentialProcess = 'set AWS_TEST_ACCOUNT=123456789&& echo '
                . $json;
        } else {
            $credentialProcess = "AWS_TEST_ACCOUNT=123456789 echo '{$json}'";
        }
        $configIni = <<<EOT
[$section]
credential_process = $credentialProcess

EOT;

        file_put_contents($awsDir . '/config', $configIni);
        putenv('HOME=' . dirname($awsDir));

        $provider = CredentialProvider::defaultProvider();
        $creds = $provider()->wait();

        $this->assertSame('configFoo', $creds->getAccessKeyId());
    }

    public function testIniCredentialsPrecedeProcessConfigInDefaultChain(): void
    {
        $awsDir = $this->createTempDir('aws_') . '/.aws';
        mkdir($awsDir, 0777, true);
        file_put_contents(
            $awsDir . '/credentials',
            "[default]\n"
            . "aws_access_key_id = static\n"
            . "aws_secret_access_key = static-secret\n"
        );

        $json = '{"AccessKeyId":"process","SecretAccessKey":"process-secret",'
            . '"Version":1}';
        $credentialProcess = PHP_OS_FAMILY === 'Windows'
            ? 'echo ' . $json
            : "echo '{$json}'";
        file_put_contents(
            $awsDir . '/config',
            "[default]\ncredential_process = {$credentialProcess}\n"
        );
        putenv('HOME=' . dirname($awsDir));

        $provider = CredentialProvider::defaultProvider();
        $creds = $provider()->wait();

        $this->assertSame('static', $creds->getAccessKeyId());
    }

    public function testIniCredentialConfigDefaultChain(): void
    {
        $awsDir = $this->createTempDir('aws_') . '/.aws';
        mkdir($awsDir, 0777, true);
        $configIni = <<<EOT
[default]
aws_access_key_id = configFoo
aws_secret_access_key = baz
EOT;

        file_put_contents($awsDir . '/config', $configIni);
        putenv('HOME=' . dirname($awsDir));

        $provider = CredentialProvider::defaultProvider();
        $creds = $provider()->wait();

        $this->assertSame('configFoo', $creds->getAccessKeyId());
    }

    #[DataProvider('shouldUseEcsProvider')]
    public function testShouldUseEcs(
        string $relative,
        string $serverRelative,
        string $full,
        string $serverFull,
        bool $expected
    ): void {
        // Start from a blank slate for these specific envs
        putenv('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI=');
        putenv('AWS_CONTAINER_CREDENTIALS_FULL_URI=');
        unset(
            $_SERVER['AWS_CONTAINER_CREDENTIALS_RELATIVE_URI'],
            $_SERVER['AWS_CONTAINER_CREDENTIALS_FULL_URI']
        );

        putenv('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI' . $relative);
        $_SERVER['AWS_CONTAINER_CREDENTIALS_RELATIVE_URI'] = $serverRelative;

        putenv('AWS_CONTAINER_CREDENTIALS_FULL_URI' . $full);
        $_SERVER['AWS_CONTAINER_CREDENTIALS_FULL_URI'] = $serverFull;

        $result = CredentialProvider::shouldUseEcs();
        $this->assertEquals($expected, $result);
    }

    public static function shouldUseEcsProvider(): array
    {
        return [
            ['=foo', '', '', '', true],
            ['', 'foo', '', '', true],
            ['', '', '=bar', '', true],
            ['', '', '', 'bar', true],
            ['', '', '', '', false],
        ];
    }

    public function testCredentialsSourceFromStatic(): void
    {
        $credentials = new Credentials('foo', 'foo');

        $this->assertEquals(
            CredentialSources::STATIC,
            $credentials->getSource()
        );
    }

    public function testCredentialsSourceFromEnv(): void
    {
        putenv('AWS_ACCESS_KEY_ID=foo');
        putenv('AWS_SECRET_ACCESS_KEY=bazz');

        $credentialsProvider = CredentialProvider::env();
        $credentials = $credentialsProvider()->wait();

        $this->assertEquals(
            CredentialSources::ENVIRONMENT,
            $credentials->getSource()
        );
    }

    public function testCredentialsSourceFromStsWebIdToken(): void
    {
        $home = $this->createTempDir('home_');
        $awsDir = $home . '/.aws';
        mkdir($awsDir, 0777, true);
        putenv('HOME=' . $home);

        $tokenPath = $awsDir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token');

        $roleArn = 'arn:aws:iam::123456789012:role/role_name';
        $result = [
            'Credentials' => [
                'AccessKeyId'     => 'foo',
                'SecretAccessKey' => 'bar',
                'SessionToken'    => 'baz',
                'Expiration'      => time() + 1000
            ],
            'AssumedRoleUser' => [
                'AssumedRoleId' => 'test_user_621903f1f21f5.01530789',
                'Arn' => $roleArn
            ]
        ];

        $stsClient = new StsClient([
            'region' => 'us-east-1',
            'credentials' => false,
            'handler' => function ($command, $request) use ($result): PromiseInterface {
                return Create::promiseFor(new Result($result));
            }
        ]);

        $credentialsProvider = new AssumeRoleWithWebIdentityCredentialProvider([
            'RoleArn' => $roleArn,
            'WebIdentityTokenFile' => $tokenPath,
            'client' => $stsClient
        ]);
        $credentials = $credentialsProvider()->wait();

        $this->assertEquals(
            CredentialSources::STS_WEB_ID_TOKEN,
            $credentials->getSource()
        );
    }

    public function testCredentialsSourceFromEnvStsWebIdToken(): void
    {
        $home = $this->createTempDir('home_');
        $awsDir = $home . '/.aws';
        mkdir($awsDir, 0777, true);
        putenv('HOME=' . $home);

        $tokenPath = $awsDir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token');
        $roleArn = 'arn:aws:iam::123456789012:role/role_name';

        putenv(CredentialProvider::ENV_ARN . "={$roleArn}");
        putenv(CredentialProvider::ENV_TOKEN_FILE . "={$tokenPath}");
        putenv(CredentialProvider::ENV_ROLE_SESSION_NAME . "=TestSession");

        $result = [
            'Credentials' => [
                'AccessKeyId'     => 'foo',
                'SecretAccessKey' => 'bar',
                'SessionToken'    => 'baz',
                'Expiration'      => time() + 1000
            ],
            'AssumedRoleUser' => [
                'AssumedRoleId' => 'test_user_621903f1f21f5.01530789',
                'Arn' => $roleArn
            ]
        ];

        $stsClient = new StsClient([
            'region' => 'us-east-1',
            'credentials' => false,
            'handler' => function ($command, $request) use ($result): PromiseInterface {
                return Create::promiseFor(new Result($result));
            }
        ]);

        $credentialsProvider = CredentialProvider::assumeRoleWithWebIdentityCredentialProvider([
            'stsClient' => $stsClient
        ]);
        $credentials = $credentialsProvider()->wait();

        $this->assertEquals(
            CredentialSources::ENVIRONMENT_STS_WEB_ID_TOKEN,
            $credentials->getSource()
        );
    }

    public function testCredentialsSourceFromProfileStsWebIdToken(): void
    {
        $home = $this->createTempDir('home_');
        $awsDir = $home . '/.aws';
        mkdir($awsDir, 0777, true);
        putenv('HOME=' . $home);

        $tokenPath = $awsDir . '/my-token.jwt';
        file_put_contents($tokenPath, 'token');
        $roleArn = 'arn:aws:iam::123456789012:role/role_name';
        $profile = "test-profile";
        $configPath = $awsDir . '/my-config';
        $configData = <<<EOF
[$profile]
web_identity_token_file={$tokenPath}
role_arn=$roleArn
role_session_name=TestSession
EOF;
        file_put_contents($configPath, $configData);
        putenv(CredentialProvider::ENV_PROFILE . "=$profile");

        $result = [
            'Credentials' => [
                'AccessKeyId'     => 'foo',
                'SecretAccessKey' => 'bar',
                'SessionToken'    => 'baz',
                'Expiration'      => time() + 1000
            ],
            'AssumedRoleUser' => [
                'AssumedRoleId' => 'test_user_621903f1f21f5.01530789',
                'Arn' => $roleArn
            ]
        ];

        $stsClient = new StsClient([
            'region' => 'us-east-1',
            'credentials' => false,
            'handler' => function ($command, $request) use ($result): PromiseInterface {
                return Create::promiseFor(new Result($result));
            }
        ]);

        $credentialsProvider = CredentialProvider::assumeRoleWithWebIdentityCredentialProvider([
            'stsClient' => $stsClient,
            'filename' => $configPath
        ]);
        $credentials = $credentialsProvider()->wait();

        $this->assertEquals(
            CredentialSources::PROFILE_STS_WEB_ID_TOKEN,
            $credentials->getSource()
        );
    }

    public function testCredentialsSourceFromStsAssumeRole(): void
    {
        $stsClient = new StsClient([
            'region' => 'us-east-2',
            'credentials' => false,
            'handler' => function ($command, $request): PromiseInterface {
                return Create::promiseFor(
                    new Result([
                        'Credentials' => [
                            'AccessKeyId'     => 'foo',
                            'SecretAccessKey' => 'foo',
                            'SessionToken'    => 'token',
                            'Expiration'      => DateTimeResult::fromEpoch(time() + 600),
                        ],
                        'AssumedRoleUser' => [
                            'Arn'           => 'arn:aws:sts::123456789012:assumed-role/role-name/foo_session',
                            'AssumedRoleId' => 'AROAAAAAAA:foo_session',
                        ],
                    ])
                );
            },
        ]);

        $credentialsProvider = CredentialProvider::assumeRole([
            'assume_role_params' => [
                'RoleArn'         => 'arn:aws:iam::account-id:role/role-name',
                'RoleSessionName' => 'foo_session',
            ],
            'client' => $stsClient,
        ]);

        $credentials = $credentialsProvider()->wait();

        $this->assertEquals(
            CredentialSources::STS_ASSUME_ROLE,
            $credentials->getSource()
        );
    }

    public function testCredentialsSourceFromProfile(): void
    {
        $home = $this->createTempDir('home_');
        $awsDir = $home . '/.aws';
        mkdir($awsDir, 0777, true);
        putenv('HOME=' . $home);

        $profile = 'test-profile';
        $configPath = $awsDir . '/credentials';
        $configData = <<<EOF
[$profile]
aws_access_key_id=foo
aws_secret_access_key=foo
EOF;
        file_put_contents($configPath, $configData);

        $credentialsProvider = CredentialProvider::ini($profile, $configPath);
        $credentials = $credentialsProvider()->wait();

        $this->assertEquals(CredentialSources::PROFILE, $credentials->getSource());
    }

    public function testCredentialsSourceFromIMDS(): void
    {
        $imdsHandler = static function ($request): PromiseInterface {
            $path = $request->getUri()->getPath();
            if ($path === '/latest/api/token') {
                return Create::promiseFor(
                    new Response(200, [], Utils::streamFor(''))
                );
            } elseif ($path === '/latest/meta-data/iam/security-credentials/'
                || $path === '/latest/meta-data/iam/security-credentials-extended/'
            ) {
                return Create::promiseFor(
                    new Response(200, [], Utils::streamFor('testProfile'))
                );
            } elseif ($path === '/latest/meta-data/iam/security-credentials/testProfile'
                || $path === '/latest/meta-data/iam/security-credentials-extended/testProfile'
            ) {
                $expiration = time() + 1000;
                return Create::promiseFor(
                    new Response(
                        200,
                        [],
                        Utils::streamFor(
                            <<<EOF
{
    "Code": "Success",
    "AccessKeyId": "foo",
    "SecretAccessKey": "foo",
    "Token": "bazz",
    "Expiration": "@$expiration",
    "AccountId": "123456789012"
}
EOF
                        )
                    )
                );
            }

            throw new \RuntimeException("Unknown request to $path");
        };
        $credentialsProvider = CredentialProvider::instanceProfile([
            'client' => $imdsHandler,
        ]);
        $credentials = $credentialsProvider()->wait();

        $this->assertEquals(
            CredentialSources::IMDS,
            $credentials->getSource()
        );
    }

    public function testCredentialsSourceFromECS(): void
    {
        $ecsHandler = static function ($request): PromiseInterface {
            $expiration = time() + 1000;
            return Create::promiseFor(
                new Response(
                    200,
                    [],
                    <<<EOF
{
    "AccessKeyId": "foo",
    "SecretAccessKey": "foo",
    "Token": "bazz",
    "Expiration": "@$expiration",
    "AccountId": "123456789012"
}
EOF
                )
            );
        };
        $credentialsProvider = CredentialProvider::ecsCredentials([
            'client' => $ecsHandler,
        ]);
        $credentials = $credentialsProvider()->wait();

        $this->assertEquals(
            CredentialSources::ECS,
            $credentials->getSource()
        );
    }

    public function testCredentialsSourceFromProcess(): void
    {
        $home = $this->createTempDir('home_');
        $awsDir = $home . '/.aws';
        mkdir($awsDir, 0777, true);
        putenv('HOME=' . $home);

        $profile = 'test-profile';

        if (PHP_OS_FAMILY === 'Windows') {
            $configData = <<<EOF
[$profile]
credential_process = echo {"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1}
EOF;
        } else {
            $configData = <<<EOF
[$profile]
credential_process = echo '{"AccessKeyId":"foo","SecretAccessKey":"bar","Version":1}'
EOF;
        }

        $configPath = $awsDir . '/config';
        file_put_contents($configPath, $configData);

        $credentialsProvider = CredentialProvider::process($profile, $configPath);
        $credentials = $credentialsProvider()->wait();

        $this->assertEquals(
            CredentialSources::PROFILE_PROCESS,
            $credentials->getSource()
        );
    }

    public function testCredentialsSourceFromSso(): void
    {
        $home = $this->createTempDir('home_');
        $awsDir = $home . '/.aws';
        mkdir($awsDir, 0777, true);
        putenv('HOME=' . $home);

        $expiration = time() + 1000;
        $expirationMilliseconds = $expiration * 1000;
        $ini = <<<EOF
[default]
sso_account_id = 123456789012
sso_session = TestSession
sso_role_name = TestRole

[sso-session TestSession]
sso_start_url = testssosession.url.com
sso_region = us-east-1
EOF;
        $tokenFile = <<<EOF
{
    "startUrl": "https://d-123456789012.awsapps.com/start",
    "region": "us-east-1",
    "accessToken": "token",
    "expiresAt": "2500-12-25T21:30:00Z"
}
EOF;
        $configPath = $awsDir . '/config';
        file_put_contents($configPath, $ini);

        $tokenLocation = SsoTokenProvider::getTokenLocation('TestSession');
        if (!is_dir(dirname($tokenLocation))) {
            mkdir(dirname($tokenLocation), 0777, true);
        }
        file_put_contents($tokenLocation, $tokenFile);

        $result = [
            'roleCredentials' => [
                'accessKeyId'     => 'Foo',
                'secretAccessKey' => 'Bazz',
                'sessionToken'    => null,
                'expiration'      => $expirationMilliseconds
            ],
        ];
        $ssoClient = new SSOClient([
            'region' => 'us-east-1',
            'credentials' => false,
            'handler' => function ($command, $request) use ($result): PromiseInterface {
                return Create::promiseFor(new Result($result));
            }
        ]);

        $credentialsProvider = CredentialProvider::sso('default', $configPath, [
            'ssoClient' => $ssoClient
        ]);
        $credentials = $credentialsProvider()->wait();
        $this->assertEquals($credentials->getExpiration(), $expiration);

        $this->assertEquals(
            CredentialSources::PROFILE_SSO,
            $credentials->getSource()
        );
    }

    public function testCredentialsSourceFromSsoLegacy(): void
    {
        $home = $this->createTempDir('home_');
        $awsDir = $home . '/.aws';
        mkdir($awsDir, 0777, true);
        putenv('HOME=' . $home);

        $expiration = time() + 1000;
        $ini = <<<EOF
[default]
sso_start_url = testssosession.url.com
sso_region = us-east-1
sso_account_id = 123456789012
sso_role_name = TestSession
EOF;
        $tokenFile = <<<EOF
{
    "startUrl": "https://d-123456789012.awsapps.com/start",
    "region": "us-east-1",
    "accessToken": "token",
    "expiresAt": "2500-12-25T21:30:00Z"
}
EOF;
        $configPath = $awsDir . '/config';
        file_put_contents($configPath, $ini);

        $tokenFileDir = $awsDir . "/sso/cache/";
        if (!is_dir($tokenFileDir)) {
            mkdir($tokenFileDir, 0777, true);
        }
        $tokenFileName = $tokenFileDir . sha1("testssosession.url.com") . '.json';
        file_put_contents($tokenFileName, $tokenFile);

        $result = [
            'roleCredentials' => [
                'accessKeyId'     => 'Foo',
                'secretAccessKey' => 'Bazz',
                'sessionToken'    => null,
                'expiration'      => $expiration
            ],
        ];
        $ssoClient = new SSOClient([
            'region' => 'us-east-1',
            'credentials' => false,
            'handler' => function ($command, $request) use ($result): PromiseInterface {
                return Create::promiseFor(new Result($result));
            }
        ]);

        $credentialsProvider = CredentialProvider::sso('default', $configPath, [
            'ssoClient' => $ssoClient
        ]);
        $credentials = $credentialsProvider()->wait();

        $this->assertEquals(
            CredentialSources::PROFILE_SSO_LEGACY,
            $credentials->getSource()
        );
    }

    public function testLoginResolvesRegionFromConfig(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('Failed to load cached credentials');
        
        $awsDir = $this->createAwsHome();

        $ini = <<<EOT
[profile testProfile]
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        
        $provider = CredentialProvider::login(
            'testProfile',
            ['region' => 'us-west-2']
        );
        
        $this->assertIsCallable($provider);

        $provider()->wait();
    }

    public function testLoginResolvesRegionFromEnv(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('Failed to load cached credentials');
        
        $awsDir = $this->createAwsHome();

        $ini = <<<EOT
[profile testProfile]
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        
        putenv(CredentialProvider::ENV_REGION . '=eu-west-1');
        
        $provider = CredentialProvider::login('testProfile');
        $this->assertIsCallable($provider);

        $provider()->wait();
    }

    public function testLogintResolvesRegionFromProfile(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('Failed to load cached credentials');

        $awsDir = $this->createAwsHome();
        $ini = <<<EOT
[profile testProfile]
region = ap-south-1
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);

        $provider = CredentialProvider::login('testProfile');
        $this->assertIsCallable($provider);

        $provider()->wait();
    }

    public function testLoginFailsWithMissingRegion(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('Unable to determine region');
        
        $awsDir = $this->createAwsHome();
        
        // Create a profile without region
        $ini = <<<EOT
[profile testProfile]
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        // Fresh token without signInRegion still needs a region
        $this->createLoginTokenCache(
            $awsDir,
            'arn:aws:iam::123456789012:user/TestUser',
            '+1 hour'
        );
        
        $provider = CredentialProvider::login('testProfile');

        $provider()->wait();
    }

    public function testLoginUsesDefaultProfileWhenNotSpecified(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('default');
        
        $awsDir = $this->createAwsHome();

        file_put_contents($awsDir . '/config', '');
        
        // Test with no profile argument - should use 'default'
        $provider = CredentialProvider::login(
            null,
            ['region' => 'us-east-1']
        );
        
        $this->assertIsCallable($provider);

        $provider()->wait();
    }

    public function testLoginUsesProfileFromEnvWhenNotSpecified(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('envProfile');
        
        $awsDir = $this->createAwsHome();

        file_put_contents($awsDir . '/config', '');
        
        putenv(CredentialProvider::ENV_PROFILE . '=envProfile');
        
        $provider = CredentialProvider::login(
            null,
            ['region' => 'us-east-1']
        );
        
        $this->assertIsCallable($provider);

        $provider()->wait();
    }

    public function testLoginHandlesClientCreationFailure(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('Unable to determine region');
        
        $awsDir = $this->createAwsHome();

        $ini = <<<EOT
[profile testProfile]
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        // Fresh token without signInRegion still needs a region
        $this->createLoginTokenCache(
            $awsDir,
            'arn:aws:iam::123456789012:user/TestUser',
            '+1 hour'
        );
        
        // Empty region should trigger "No region configured" error
        $provider = CredentialProvider::login(
            'testProfile',
            ['region' => '']
        );

        $provider()->wait();
    }

    public function testLoginUsesSignInRegionWithoutOtherRegion(): void
    {
        $awsDir = $this->createAwsHome();

        $ini = <<<EOT
[profile testProfile]
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        $this->createLoginTokenCache(
            $awsDir,
            'arn:aws:iam::123456789012:user/TestUser',
            '+1 hour',
            'eu-west-1'
        );

        $credentials = CredentialProvider::login('testProfile')()->wait();

        $this->assertSame(CredentialSources::PROFILE_LOGIN, $credentials->getSource());
        $this->assertSame('testKey', $credentials->getAccessKeyId());
    }

    public function testLoginUsesSignInRegionWithInvalidRegion(): void
    {
        $awsDir = $this->createAwsHome();

        $ini = <<<EOT
[profile testProfile]
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        $this->createLoginTokenCache(
            $awsDir,
            'arn:aws:iam::123456789012:user/TestUser',
            '+1 hour',
            'eu-west-1'
        );

        // The invalid region is never used because the token has a signInRegion
        $credentials = CredentialProvider::login(
            'testProfile',
            ['region' => 'bad region!']
        )()->wait();

        $this->assertSame('testKey', $credentials->getAccessKeyId());
    }

    public function testLoginWithoutSignInRegionFailsWithInvalidRegion(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('Unable to create the Sign-In service client');

        $awsDir = $this->createAwsHome();

        $ini = <<<EOT
[profile testProfile]
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        $this->createLoginTokenCache(
            $awsDir,
            'arn:aws:iam::123456789012:user/TestUser',
            '+1 hour'
        );

        CredentialProvider::login('testProfile', ['region' => 'bad region!'])()->wait();
    }

    public function testLoginHandlesInvalidProfileName(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('nonExistentProfile');
        
        $awsDir = $this->createAwsHome();
        
        // Create empty config file
        file_put_contents($awsDir . '/config', '');
        
        $provider = CredentialProvider::login(
            'nonExistentProfile',
            ['region' => 'us-east-1']
        );

        $provider()->wait();
    }

    public function testLoginSuccessfullyRetrievesCredentialsFromCache(): void
    {
        $awsDir = $this->createAwsHome();
        
        // Create config with login_session
        $ini = <<<EOT
[default]
region = us-east-1
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        
        // Create cache directory and token file
        $cacheDir = $awsDir . '/login/cache';
        mkdir($cacheDir, 0777, true);
        
        $sessionHash = hash('sha256', trim('arn:aws:iam::123456789012:user/TestUser'));
        $tokenFile = $cacheDir . '/' . $sessionHash . '.json';
        
        $expiration = (new DateTimeResult('+1 hour'))->format('Y-m-d\TH:i:s\Z');
        $tokenData = json_encode([
            'accessToken' => [
                'accessKeyId' => 'testKey',
                'secretAccessKey' => 'testSecret',
                'sessionToken' => 'testToken',
                'accountId' => '123456789012',
                'expiresAt' => $expiration
            ],
            'tokenType' => 'aws_sigv4',
            'refreshToken' => 'testRefresh',
            'idToken' => 'testId',
            'clientId' => 'arn:aws:signin:::devtools/same-device',
            'dpopKey' => '-----BEGIN EC PRIVATE KEY-----
MHcCAQEEIFDZHUzOG1Pzq+6F0mjMlOSp1syN9LRPBuHMoCFXTcXhoAoGCCqGSM49
AwEHoUQDQgAE9qhj+KtcdHj1kVgwxWWWw++tqoh7H7UHs7oXh8jBbgF47rrYGC+t
djiIaHK3dBvvdE7MGj5HsepzLm3Kj91bqA==
-----END EC PRIVATE KEY-----'
        ]);
        
        file_put_contents($tokenFile, $tokenData);
        
        $provider = CredentialProvider::login('default', ['region' => 'us-west-2']);
        $credentials = $provider()->wait();
        
        $this->assertEquals(CredentialSources::PROFILE_LOGIN, $credentials->getSource());
        $this->assertEquals('testKey', $credentials->getAccessKeyId());
        $this->assertEquals('testSecret', $credentials->getSecretKey());
        $this->assertEquals('testToken', $credentials->getSecurityToken());
        $this->assertEquals('123456789012', $credentials->getAccountId());
    }

    public function testLoginAddedToDefaultChain(): void
    {
        $awsDir = $this->createAwsHome();
        
        // Create config with login_session
        $ini = <<<EOT
[default]
region = us-east-1
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        
        // Create cache directory and token file
        $cacheDir = $awsDir . '/login/cache';
        mkdir($cacheDir, 0777, true);
        
        $sessionHash = hash('sha256', trim('arn:aws:iam::123456789012:user/TestUser'));
        $tokenFile = $cacheDir . '/' . $sessionHash . '.json';
        
        $expiration = (new DateTimeResult('+1 hour'))->format('Y-m-d\TH:i:s\Z');
        $tokenData = json_encode([
            'accessToken' => [
                'accessKeyId' => 'loginKey',
                'secretAccessKey' => 'loginSecret',
                'sessionToken' => 'loginToken',
                'accountId' => '123456789012',
                'expiresAt' => $expiration
            ],
            'tokenType' => 'aws_sigv4',
            'refreshToken' => 'testRefresh',
            'idToken' => 'testId',
            'clientId' => 'arn:aws:signin:::devtools/same-device',
            'dpopKey' => '-----BEGIN EC PRIVATE KEY-----
MHcCAQEEIFDZHUzOG1Pzq+6F0mjMlOSp1syN9LRPBuHMoCFXTcXhoAoGCCqGSM49
AwEHoUQDQgAE9qhj+KtcdHj1kVgwxWWWw++tqoh7H7UHs7oXh8jBbgF47rrYGC+t
djiIaHK3dBvvdE7MGj5HsepzLm3Kj91bqA==
-----END EC PRIVATE KEY-----'
        ]);
        
        file_put_contents($tokenFile, $tokenData);
        
        $creds = call_user_func(CredentialProvider::defaultProvider())->wait();

        $this->assertSame('loginKey', $creds->getAccessKeyId());
        $this->assertSame('loginSecret', $creds->getSecretKey());
        $this->assertSame('loginToken', $creds->getSecurityToken());
    }

    public function testLoginUsedFromCacheInDefaultChain(): void
    {
        $this->createAwsHome();
        
        $cache = new LruArrayCache();
        $cachedCreds = new Credentials(
            'cachedLoginKey',
            'cachedLoginSecret',
            'cachedLoginToken',
            PHP_INT_MAX
        );
        $cache->set('aws_cached_login_credentials', $cachedCreds);
        
        $credentials = call_user_func(CredentialProvider::defaultProvider([
            'credentials' => $cache,
        ]))->wait();
        
        $this->assertSame('cachedLoginKey', $credentials->getAccessKeyId());
        $this->assertSame('cachedLoginSecret', $credentials->getSecretKey());
        $this->assertSame('cachedLoginToken', $credentials->getSecurityToken());
    }

    #[DataProvider('loginInvalidCacheProvider')]
    public function testLoginWithInvalidCache(
        string $cacheContent,
        string $expectedMessage,
        string $testDescription
    ): void {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage($expectedMessage);
        
        $awsDir = $this->createAwsHome();
        
        $ini = <<<EOT
[default]
region = us-east-1
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        
        // Create cache directory and token file
        $cacheDir = $awsDir . '/login/cache';
        mkdir($cacheDir, 0777, true);
        
        $sessionHash = hash('sha256', trim('arn:aws:iam::123456789012:user/TestUser'));
        $tokenFile = $cacheDir . '/' . $sessionHash . '.json';
        
        file_put_contents($tokenFile, $cacheContent);
        
        $provider = CredentialProvider::login('default');
        $provider()->wait();
    }

    public static function loginInvalidCacheProvider(): array
    {
        $validDpopKey = '-----BEGIN EC PRIVATE KEY-----
MHcCAQEEIFDZHUzOG1Pzq+6F0mjMlOSp1syN9LRPBuHMoCFXTcXhoAoGCCqGSM49
AwEHoUQDQgAE9qhj+KtcdHj1kVgwxWWWw++tqoh7H7UHs7oXh8jBbgF47rrYGC+t
djiIaHK3dBvvdE7MGj5HsepzLm3Kj91bqA==
-----END EC PRIVATE KEY-----';

        return [
            'invalid JSON' => [
                'not valid json {',
                'Invalid JSON',
                'Cache file contains invalid JSON'
            ],
            'missing refreshToken' => [
                json_encode([
                    'accessToken' => [
                        'accessKeyId' => 'testKey',
                        'secretAccessKey' => 'testSecret',
                        'sessionToken' => 'testToken',
                        'accountId' => '123456789012',
                        'expiresAt' => '2500-01-01T00:00:00Z'
                    ],
                    'tokenType' => 'aws_sigv4',
                    // Missing refreshToken
                    'idToken' => 'testId',
                    'clientId' => 'arn:aws:signin:::devtools/same-device',
                    'dpopKey' => $validDpopKey
                ]),
                'Missing required keys',
                'Cache file missing required refreshToken key'
            ],
            'missing accessKeyId' => [
                json_encode([
                    'accessToken' => [
                        // Missing accessKeyId
                        'secretAccessKey' => 'testSecret',
                        'sessionToken' => 'testToken',
                        'accountId' => '123456789012',
                        'expiresAt' => '2500-01-01T00:00:00Z'
                    ],
                    'tokenType' => 'aws_sigv4',
                    'refreshToken' => 'testRefresh',
                    'idToken' => 'testId',
                    'clientId' => 'arn:aws:signin:::devtools/same-device',
                    'dpopKey' => $validDpopKey
                ]),
                'Missing required keys',
                'Cache file missing required accessKeyId in accessToken'
            ],
            'invalid DPoP key' => [
                json_encode([
                    'accessToken' => [
                        'accessKeyId' => 'testKey',
                        'secretAccessKey' => 'testSecret',
                        'sessionToken' => 'testToken',
                        'accountId' => '123456789012',
                        'expiresAt' => '2500-01-01T00:00:00Z'
                    ],
                    'tokenType' => 'aws_sigv4',
                    'refreshToken' => 'testRefresh',
                    'idToken' => 'testId',
                    'clientId' => 'arn:aws:signin:::devtools/same-device',
                    'dpopKey' => 'invalid key data'
                ]),
                'Failed to load DPoP private key',
                'Cache file contains invalid DPoP private key'
            ],
        ];
    }

    public function testLoginWithProfilePrefix(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('Failed to load cached credentials');
        
        $awsDir = $this->createAwsHome();
        
        // Use "profile myprofile" prefix format
        $ini = <<<EOT
[profile myprofile]
region = us-east-1
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        
        $provider = CredentialProvider::login('myprofile');
        $this->assertIsCallable($provider);
        
        $provider()->wait();
    }

    public function testLoginMemoizes(): void
    {
        $awsDir = $this->createAwsHome();
        
        $ini = <<<EOT
[default]
region = us-east-1
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        
        // Create cache directory and token file
        $cacheDir = $awsDir . '/login/cache';
        mkdir($cacheDir, 0777, true);
        
        $sessionHash = hash('sha256', trim('arn:aws:iam::123456789012:user/TestUser'));
        $tokenFile = $cacheDir . '/' . $sessionHash . '.json';
        
        $expiration = (new DateTimeResult('+1 hour'))->format('Y-m-d\TH:i:s\Z');
        $tokenData = json_encode([
            'accessToken' => [
                'accessKeyId' => 'testKey',
                'secretAccessKey' => 'testSecret',
                'sessionToken' => 'testToken',
                'accountId' => '123456789012',
                'expiresAt' => $expiration
            ],
            'tokenType' => 'aws_sigv4',
            'refreshToken' => 'testRefresh',
            'idToken' => 'testId',
            'clientId' => 'arn:aws:signin:::devtools/same-device',
            'dpopKey' => '-----BEGIN EC PRIVATE KEY-----
MHcCAQEEIFDZHUzOG1Pzq+6F0mjMlOSp1syN9LRPBuHMoCFXTcXhoAoGCCqGSM49
AwEHoUQDQgAE9qhj+KtcdHj1kVgwxWWWw++tqoh7H7UHs7oXh8jBbgF47rrYGC+t
djiIaHK3dBvvdE7MGj5HsepzLm3Kj91bqA==
-----END EC PRIVATE KEY-----'
        ]);
        
        file_put_contents($tokenFile, $tokenData);
        
        $called = 0;
        $baseProvider = function () use (&$called) {
            $called++;
            return call_user_func(CredentialProvider::login('default',));
        };
        
        $memoized = CredentialProvider::memoize($baseProvider);
        
        $creds1 = $memoized()->wait();
        $creds2 = $memoized()->wait();
        
        $this->assertSame(1, $called);
        $this->assertSame($creds1->getAccessKeyId(), $creds2->getAccessKeyId());
        $this->assertSame($creds1->getSecretKey(), $creds2->getSecretKey());
    }

    public function testLoginMemoizeCachesMissingTokenError(): void
    {
        $awsDir = $this->createAwsHome();
        
        $ini = <<<EOT
[default]
region = us-east-1
login_session = arn:aws:iam::123456789012:user/TestUser
EOT;
        file_put_contents($awsDir . '/config', $ini);
        // No cache file, so it will fail
        
        $called = 0;
        $baseProvider = function () use (&$called) {
            $called++;
            return call_user_func(CredentialProvider::login('default'));
        };
        
        $memoized = CredentialProvider::memoize($baseProvider);

        foreach ([1, 2] as $attempt) {
            try {
                $memoized()->wait();
                $this->fail("Expected a non-recoverable error on call {$attempt}.");
            } catch (NonRecoverableCredentialsException $e) {
                $this->assertStringContainsString('Failed to load cached credentials', $e->getMessage());
            }
        }
        // The non-recoverable error is cached for 1 to 5 seconds.
        $this->assertSame(1, $called);
    }

    public function testLoginWithMissingConfigFile(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('Unable to load configuration file');
        
        $awsDir = $this->createAwsHome();
        // Don't create  config file
        
        $provider = CredentialProvider::login('default', ['region' => 'us-west-2']);
        $provider()->wait();
    }

    public function testLoginWithEmptyLoginSession(): void
    {
        $this->expectException(CredentialsException::class);
        $this->expectExceptionMessage('login_session');
        
        $awsDir = $this->createAwsHome();
        
        $ini = <<<EOT
[default]
region = us-east-1
login_session = 
EOT;
        file_put_contents($awsDir . '/config', $ini);
        
        $provider = CredentialProvider::login('default');
        $provider()->wait();
    }

    private const COMPLIANCE_BASE_TIME = 1000000000;

    public static function credentialRefreshComplianceCases(): array
    {
        $path = __DIR__ . '/fixtures/credential-refresh-tests.json';
        $cases = json_decode(file_get_contents($path), true);

        $out = [];
        foreach ($cases as $i => $case) {
            $out[sprintf('#%02d %s', $i, $case['documentation'] ?? '')] = [$case];
        }

        return $out;
    }

    /**
     * Runs the credential refresh spec test cases against memoize(). Configured
     * windows and invalidation aren't supported, so those cases are skipped.
     */
    #[DataProvider('credentialRefreshComplianceCases')]
    public function testCredentialRefreshCompliance(array $case): void
    {
        $given = $case['given'];

        if (isset($given['configuredAdvisoryWindowSeconds'])) {
            $this->markTestSkipped(
                'Customer-configured advisory refresh windows are not supported.'
            );
        }
        foreach ($case['steps'] as $step) {
            if ($step['type'] === 'invalidate') {
                $this->markTestSkipped(
                    'Invalidation on authentication failure is not implemented '
                    . 'in the closure-based design.'
                );
            }
        }

        // Swallow the E_USER_WARNING emitted on a failed refresh. Behavior is
        // asserted separately.
        set_error_handler(static function (): bool { return true; }, E_USER_WARNING);
        try {
            $this->setComplianceNow(self::COMPLIANCE_BASE_TIME);

            $source = new ScriptedSourceClosure();
            $provider = CredentialProvider::memoize($source);

            $this->seedComplianceState($provider, $source, $given);

            foreach ($case['steps'] as $step) {
                $this->runComplianceStep($provider, $source, $step);
            }
        } finally {
            restore_error_handler();
            unset($_SERVER['aws_time']);
        }
    }

    /** Sets the time that time() returns inside Aws\Credentials during the test. */
    private function setComplianceNow(int $now): void
    {
        $_SERVER['aws_time'] = $now;
    }

    private function complianceNow(): int
    {
        return $_SERVER['aws_time'];
    }

    private function seedComplianceState($provider, ScriptedSourceClosure $source, array $given): void
    {
        $state = $given['cachedCredentials'];
        if ($state === 'none') {
            return;
        }

        $lifetime = 3600; // advisory window 900s, mandatory 60s
        $akid = $given['accessKeyId'] ?? 'AKID-SEED';
        $source->queue($this->complianceFreshCreds($lifetime, $akid));
        $provider()->wait();

        switch ($state) {
            case 'valid':
                break;
            case 'advisory':
                $this->setComplianceNow($this->complianceNow() + $lifetime - 800); // inside 900s advisory, outside 60s mandatory
                break;
            case 'mandatory':
                $this->setComplianceNow($this->complianceNow() + $lifetime - 30);  // inside 60s mandatory
                break;
            case 'expired':
                $this->setComplianceNow($this->complianceNow() + $lifetime + 10);
                break;
            default:
                $this->fail("Unknown cachedCredentials state: {$state}");
        }

        $source->resetContacted();
    }

    private function runComplianceStep($provider, ScriptedSourceClosure $source, array $step): void
    {
        if ($step['type'] === 'advanceTime') {
            $this->setComplianceNow($this->complianceNow() + $step['seconds']);
            return;
        }
        if ($step['type'] === 'getCredentials') {
            $this->runComplianceGetCredentials($provider, $source, $step);
            return;
        }
        $this->fail("Unknown step type: {$step['type']}");
    }

    private function runComplianceGetCredentials($provider, ScriptedSourceClosure $source, array $step): void
    {
        $expected = $step['expected'];

        if (isset($step['response'])) {
            $source->queue(
                $this->complianceResponseFor($step['response'], $step['lifetimeSeconds'] ?? 3600)
            );
        }
        $source->resetContacted();

        $result = null;
        $error = null;
        try {
            $result = $provider()->wait();
        } catch (\Throwable $e) {
            $error = $e;
        }

        $this->assertSame(
            $expected['sourceContacted'],
            $source->wasContacted(),
            'sourceContacted mismatch'
        );

        switch ($expected['result']) {
            case 'newCredentials':
                $this->assertInstanceOf(Credentials::class, $result);
                $this->assertTrue($source->lastReturnedIs($result), 'expected freshly returned credentials');
                break;
            case 'cachedCredentials':
                $this->assertInstanceOf(Credentials::class, $result);
                $this->assertFalse($source->lastReturnedIs($result), 'expected existing cached credentials');
                break;
            case 'noCredentialsError':
                $this->assertInstanceOf(NoCredentialsException::class, $error);
                break;
            case 'nonRecoverableError':
                $this->assertInstanceOf(NonRecoverableCredentialsExceptionInterface::class, $error);
                break;
            default:
                $this->fail("Unknown expected result: {$expected['result']}");
        }

        if (isset($expected['advisoryWindowSeconds'])) {
            $this->assertComplianceAdvisoryWindow($expected['advisoryWindowSeconds'], $result);
        }
    }

    /**
     * Checks the advisory window on a separate provider so the case under test
     * isn't affected: no refresh 1 second before the window, a refresh 1 second
     * after.
     */
    private function assertComplianceAdvisoryWindow(int $window, $creds): void
    {
        $lifetime = $creds->getExpiration() - $this->complianceNow();
        $savedNow = $this->complianceNow();

        $base = self::COMPLIANCE_BASE_TIME;
        $expiration = $base + $lifetime;

        $probeSource = new ScriptedSourceClosure();
        $probeProvider = CredentialProvider::memoize($probeSource);

        $this->setComplianceNow($base);
        $probeSource->queue(new Credentials('AKID-PROBE', 'secret', 'token', $expiration, null, CredentialSources::STS_ASSUME_ROLE));
        $probeProvider()->wait();

        // Just outside the window -> no source contact.
        $this->setComplianceNow($expiration - $window - 1);
        $probeSource->resetContacted();
        $probeProvider()->wait();
        $this->assertFalse($probeSource->wasContacted(), "expected no refresh just before the {$window}s advisory window");

        // Just inside the window -> source contacted.
        $this->setComplianceNow($expiration - $window + 1);
        $probeSource->queue(new Credentials('AKID-PROBE2', 'secret', 'token', ($expiration - $window + 1) + 3600, null, CredentialSources::STS_ASSUME_ROLE));
        $probeSource->resetContacted();
        $probeProvider()->wait();
        $this->assertTrue($probeSource->wasContacted(), "expected a refresh just inside the {$window}s advisory window");

        $this->setComplianceNow($savedNow);
    }

    private function complianceResponseFor(string $response, int $lifetime)
    {
        switch ($response) {
            case 'freshCredentials':
                return $this->complianceFreshCreds($lifetime, 'AKID-FRESH-' . uniqid());
            case 'staleCredentials':
                return new Credentials('AKID-STALE', 'secret', 'token', $this->complianceNow() - 1, null, CredentialSources::STS_ASSUME_ROLE);
            case 'error':
                return Create::rejectionFor(new \RuntimeException('source unreachable'));
            case 'nonRecoverableError':
                return Create::rejectionFor(new NonRecoverableCredentialsException('reauthenticate required'));
            default:
                $this->fail("Unknown response type: {$response}");
        }
    }

    private function complianceFreshCreds(int $lifetime, string $akid): Credentials
    {
        return new Credentials($akid, 'secret', 'token', $this->complianceNow() + $lifetime, null, CredentialSources::STS_ASSUME_ROLE);
    }
}
